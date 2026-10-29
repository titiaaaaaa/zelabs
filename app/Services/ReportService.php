<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Génère les données d'un rapport pour une période donnée.
     *
     * @param  CarbonInterface $from
     * @param  CarbonInterface $to
     * @param  int|null        $clientId  null = toutes les données (admin)
     * @return array
     */
    public function generate(CarbonInterface $from, CarbonInterface $to, ?int $clientId = null): array
    {
        $baseQuery = Order::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()]);
        if ($clientId) {
            $baseQuery->where('client_id', $clientId);
        }

        // ── Commandes ────────────────────────────────────────────────────────
        $totalOrders    = (clone $baseQuery)->count();
        $delivered      = (clone $baseQuery)->where('status', Order::STATUS_DELIVERED)->count();
        $refused        = (clone $baseQuery)->whereIn('status', [Order::STATUS_REFUSED, Order::STATUS_CANCELLED])->count();
        $returned       = (clone $baseQuery)->where('status', Order::STATUS_RETURNED)->count();
        $failed         = (clone $baseQuery)->whereIn('status', [Order::STATUS_FAILED_DELIVERY, Order::STATUS_HIJACKED])->count();
        $inProgress     = (clone $baseQuery)->whereIn('status', [
            Order::STATUS_NEW, Order::STATUS_PENDING, Order::STATUS_CLOSING,
            Order::STATUS_CONFIRMED, Order::STATUS_PREPARED, Order::STATUS_SHIPPED, Order::STATUS_IN_DELIVERY,
        ])->count();

        $deliveryRate = $totalOrders > 0 ? round(($delivered / $totalOrders) * 100, 1) : 0;
        $revenue      = (clone $baseQuery)->where('status', Order::STATUS_DELIVERED)->sum('total');

        // ── Par jour (pour le graphique) ──────────────────────────────────────
        $dailyQuery = (clone $baseQuery)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $days = collect();
        $cursor = $from->copy();
        while ($cursor->lte($to)) {
            $days->put($cursor->format('Y-m-d'), $dailyQuery->get($cursor->format('Y-m-d'), 0));
            $cursor->addDay();
        }

        // ── Par statut ────────────────────────────────────────────────────────
        $byStatus = (clone $baseQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->pluck('total', 'status');

        // ── Par pays ──────────────────────────────────────────────────────────
        $byCountry = (clone $baseQuery)
            ->select('customer_country', DB::raw('COUNT(*) as total'))
            ->groupBy('customer_country')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // ── Détail des commandes ──────────────────────────────────────────────
        $orders = (clone $baseQuery)
            ->with(['client', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        // ── Mouvements de stock ───────────────────────────────────────────────
        $stockMovements = StockMovement::with(['product', 'user'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when($clientId, fn($q) => $q->whereHas('product', fn($q) => $q->where('client_id', $clientId)))
            ->orderByDesc('created_at')
            ->get();

        $stockIn  = $stockMovements->where('type', StockMovement::TYPE_IN)->sum('quantity');
        $stockOut = $stockMovements->where('type', StockMovement::TYPE_OUT)->sum('quantity');

        return compact(
            'from', 'to', 'clientId',
            'totalOrders', 'delivered', 'refused', 'returned', 'failed', 'inProgress',
            'deliveryRate', 'revenue',
            'days', 'byStatus', 'byCountry',
            'orders', 'stockMovements', 'stockIn', 'stockOut'
        );
    }

    /**
     * Génère le contenu CSV d'un rapport de commandes.
     */
    public function toCsv(array $data): string
    {
        $lines = [];

        // En-tête
        $lines[] = implode(',', [
            'Référence', 'Client Marchand', 'Destinataire', 'Téléphone',
            'Ville', 'Pays', 'Statut', 'Total', 'Date',
        ]);

        foreach ($data['orders'] as $order) {
            $lines[] = implode(',', array_map(fn($v) => '"' . str_replace('"', '""', $v) . '"', [
                '#' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
                $order->client?->name ?? '',
                $order->customer_name,
                $order->customer_phone,
                $order->customer_city,
                $order->customer_country,
                $order->status,
                number_format($order->total, 2, '.', ''),
                $order->created_at->format('d/m/Y H:i'),
            ]));
        }

        return implode("\n", $lines);
    }

    /**
     * Génère un fichier Excel (XML SpreadsheetML - compatible Excel, LibreOffice, Google Sheets).
     * Pas besoin de ext-gd ni de PhpSpreadsheet.
     */
    public function toExcel(array $data): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
            xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'."\n";
        $xml .= '<Worksheet ss:Name="Rapport Commandes"><Table>'."\n";

        // En-têtes
        $headers = ['Référence', 'Client Marchand', 'Destinataire', 'Téléphone', 'Ville', 'Pays', 'Statut', 'Total', 'Date'];
        $xml .= '<Row>' . implode('', array_map(
            fn($h) => '<Cell><Data ss:Type="String">' . htmlspecialchars($h) . '</Data></Cell>',
            $headers
        )) . '</Row>' . "\n";

        foreach ($data['orders'] as $order) {
            $cells = [
                '#' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
                $order->client?->name ?? '',
                $order->customer_name,
                $order->customer_phone,
                $order->customer_city,
                $order->customer_country,
                $order->status,
                number_format($order->total, 2, '.', ''),
                $order->created_at->format('d/m/Y H:i'),
            ];

            $xml .= '<Row>' . implode('', array_map(
                fn($v) => '<Cell><Data ss:Type="String">' . htmlspecialchars($v) . '</Data></Cell>',
                $cells
            )) . '</Row>' . "\n";
        }

        $xml .= '</Table></Worksheet></Workbook>';
        return $xml;
    }
}
