<?php

namespace App\Livewire\Reports;

use App\Models\Client;
use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('components.layouts.app')]
#[Title('Rapports')]
class ReportIndex extends Component
{
    public string $period   = 'month';   // today | week | month | custom
    public string $dateFrom = '';
    public string $dateTo   = '';
    public int    $clientId = 0;
    public bool   $loaded   = false;
    public array  $data     = [];

    public function mount(): void
    {
        $this->dateTo   = now()->format('Y-m-d');
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
        $this->loaded = false;

        match ($period) {
            'today' => [
                $this->dateFrom = today()->format('Y-m-d'),
                $this->dateTo   = today()->format('Y-m-d'),
            ],
            'week' => [
                $this->dateFrom = now()->startOfWeek()->format('Y-m-d'),
                $this->dateTo   = now()->endOfWeek()->format('Y-m-d'),
            ],
            'month' => [
                $this->dateFrom = now()->startOfMonth()->format('Y-m-d'),
                $this->dateTo   = now()->endOfMonth()->format('Y-m-d'),
            ],
            default => null, // custom : l'utilisateur modifie les dates
        };
    }

    public function generate(): void
    {
        $this->validate([
            'dateFrom' => 'required|date',
            'dateTo'   => 'required|date|after_or_equal:dateFrom',
        ]);

        $service    = new ReportService();
        $clientId   = $this->clientId ?: null;

        // Si l'utilisateur est un client, forcer son propre clientId
        if (auth()->user()->isClient()) {
            $clientId = auth()->user()->client_id;
        }

        $this->data   = $service->generate(
            Carbon::parse($this->dateFrom),
            Carbon::parse($this->dateTo),
            $clientId
        );
        $this->loaded = true;
    }

    public function exportCsv(): StreamedResponse
    {
        if (empty($this->data)) {
            $this->generate();
        }

        $service  = new ReportService();
        $content  = $service->toCsv($this->data);
        $filename = 'rapport_zlms_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($content) {
            echo "\xEF\xBB\xBF"; // BOM UTF-8 pour Excel
            echo $content;
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportExcel(): StreamedResponse
    {
        if (empty($this->data)) {
            $this->generate();
        }

        $service  = new ReportService();
        $content  = $service->toExcel($this->data);
        $filename = 'rapport_zlms_' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function render()
    {
        $clients = Client::orderBy('name')->get();
        return view('livewire.reports.report-index', compact('clients'));
    }
}
