<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport ZLMS - {{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 12px; color: #1e293b; background: white; }

        .header { background: #0b1120; color: white; padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; }
        .header .logo { display: flex; align-items: center; gap: 12px; }
        .header .logo-icon { width: 36px; height: 36px; background: #4e65b6; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; }
        .header .title { font-size: 20px; font-weight: 700; letter-spacing: -0.5px; }
        .header .subtitle { font-size: 11px; color: #94a3b8; margin-top: 2px; }
        .header .meta { text-align: right; font-size: 11px; color: #94a3b8; }
        .header .meta strong { color: white; }

        .content { padding: 24px 32px; }

        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
        .kpi { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; text-align: center; }
        .kpi .value { font-size: 22px; font-weight: 700; color: #0b1120; }
        .kpi .label { font-size: 10px; color: #64748b; margin-top: 3px; text-transform: uppercase; letter-spacing: 0.5px; }
        .kpi.green .value { color: #059669; }
        .kpi.red .value { color: #dc2626; }
        .kpi.blue .value { color: #4e65b6; }

        .section-title { font-size: 13px; font-weight: 700; color: #0b1120; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid #e2e8f0; }

        .stats-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .stat-block { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; }
        .stat-item { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        .stat-item:last-child { border-bottom: none; }
        .stat-item .name { color: #64748b; }
        .stat-item .count { font-weight: 600; color: #0b1120; }

        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        thead tr { background: #0b1120; color: white; }
        thead th { padding: 8px 10px; text-align: left; font-weight: 600; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 6px 10px; color: #334155; border-bottom: 1px solid #e2e8f0; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 99px; font-size: 9px; font-weight: 600; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-amber { background: #fef3c7; color: #92400e; }
        .badge-default { background: #f1f5f9; color: #475569; }

        .footer { margin-top: 32px; padding: 16px 32px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; font-size: 10px; color: #94a3b8; }

        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="background:#1e293b;color:white;padding:12px 32px;display:flex;gap:12px;align-items:center;">
        <button onclick="window.print()" style="background:#4e65b6;color:white;border:none;padding:8px 20px;border-radius:8px;cursor:pointer;font-size:12px;font-weight:600;">
            🖨️ Imprimer / Sauvegarder PDF
        </button>
        <button onclick="window.close()" style="background:transparent;color:#94a3b8;border:1px solid #334155;padding:8px 16px;border-radius:8px;cursor:pointer;font-size:12px;">
            Fermer
        </button>
        <span style="color:#64748b;font-size:11px;">Utilise Ctrl+P ou le bouton ci-dessus pour exporter en PDF</span>
    </div>

    <div class="header">
        <div class="logo">
            <div class="logo-icon">Z</div>
            <div>
                <div class="title">ZLMS - Rapport d'activité</div>
                <div class="subtitle">Zelabs Logistics Management System</div>
            </div>
        </div>
        <div class="meta">
            <strong>Période : {{ $from->format('d/m/Y') }} → {{ $to->format('d/m/Y') }}</strong><br>
            Généré le {{ now()->format('d/m/Y à H:i') }}<br>
            Par {{ auth()->user()->name }}
        </div>
    </div>

    <div class="content">

        {{-- KPIs --}}
        <div class="kpis">
            <div class="kpi">
                <div class="value">{{ $totalOrders }}</div>
                <div class="label">Total commandes</div>
            </div>
            <div class="kpi green">
                <div class="value">{{ $delivered }}</div>
                <div class="label">Livrées</div>
            </div>
            <div class="kpi red">
                <div class="value">{{ $refused + $returned }}</div>
                <div class="label">Refusées / Retournées</div>
            </div>
            <div class="kpi blue">
                <div class="value">{{ $deliveryRate }}%</div>
                <div class="label">Taux de livraison</div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-block">
                <div class="section-title">Par statut</div>
                @foreach($byStatus as $status => $count)
                    <div class="stat-item">
                        <span class="name">{{ $status }}</span>
                        <span class="count">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
            <div class="stat-block">
                <div class="section-title">Top pays</div>
                @foreach($byCountry as $row)
                    <div class="stat-item">
                        <span class="name">{{ $row->customer_country ?: 'Inconnu' }}</span>
                        <span class="count">{{ $row->total }}</span>
                    </div>
                @endforeach
                <div class="stat-item" style="margin-top:8px;border-top:2px solid #e2e8f0;padding-top:8px;">
                    <span class="name" style="font-weight:600;">Chiffre d'affaires</span>
                    <span class="count" style="color:#059669;">{{ number_format($revenue, 0, ',', ' ') }}</span>
                </div>
            </div>
        </div>

        {{-- Tableau commandes --}}
        <div class="section-title" style="margin-bottom:12px;">Détail des commandes</div>
        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Destinataire</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Pays</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $badgeClass = match(true) {
                            $order->status === 'Livrée' => 'badge-green',
                            in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'badge-red',
                            in_array($order->status, ['Nouvelle','En attente']) => 'badge-amber',
                            default => 'badge-blue',
                        };
                    @endphp
                    <tr>
                        <td><strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $order->client?->name ?? '-' }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_phone }}</td>
                        <td>{{ $order->customer_city }}</td>
                        <td>{{ $order->customer_country }}</td>
                        <td>{{ number_format($order->total, 0, ',', ' ') }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ $order->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;padding:20px;color:#94a3b8;">Aucune commande</td></tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="footer">
        <span>ZLMS - Zelabs Logistics Management System</span>
        <span>{{ $orders->count() }} commande(s) · Rapport du {{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }}</span>
        <span>Page 1</span>
    </div>

</body>
</html>
