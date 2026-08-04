<?php

namespace App\Livewire\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Journal d\'audit')]
class AuditIndex extends Component
{
    use WithPagination;

    public string $search     = '';
    public string $actionFilter = '';
    public string $userFilter   = '';
    public string $dateFrom     = '';
    public string $dateTo       = '';
    public bool   $showDetail   = false;
    public ?int   $selectedId   = null;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingActionFilter(): void { $this->resetPage(); }
    public function updatingUserFilter(): void { $this->resetPage(); }

    public function viewDetail(int $id): void
    {
        $this->selectedId = $id;
        $this->showDetail = true;
    }

    public function getActionColor(string $action): string
    {
        return match($action) {
            AuditLog::ACTION_CREATE        => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
            AuditLog::ACTION_UPDATE        => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            AuditLog::ACTION_DELETE        => 'bg-red-500/10 text-red-400 border-red-500/20',
            AuditLog::ACTION_STATUS_CHANGE => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            AuditLog::ACTION_LOGIN         => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
            AuditLog::ACTION_LOGOUT        => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
            default                        => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
        };
    }

    public function getModelLabel(string $type): string
    {
        $map = [
            'App\\Models\\Order'         => 'Commande',
            'App\\Models\\Client'        => 'Client',
            'App\\Models\\Product'       => 'Produit',
            'App\\Models\\Stock'         => 'Stock',
            'App\\Models\\Delivery'      => 'Livraison',
            'App\\Models\\StockMovement' => 'Mouvement Stock',
            'App\\Models\\User'          => 'Utilisateur',
        ];

        return $map[$type] ?? class_basename($type);
    }

    public function render()
    {
        $logs = AuditLog::with('user')
            ->when($this->search, fn($q) => $q->whereHas('user', fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")))
            ->when($this->actionFilter, fn($q) => $q->where('action', $this->actionFilter))
            ->when($this->userFilter, fn($q) => $q->where('user_id', $this->userFilter))
            ->when($this->dateFrom, fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->orderByDesc('created_at')
            ->paginate(25);

        $stats = [
            'total'   => AuditLog::count(),
            'today'   => AuditLog::whereDate('created_at', today())->count(),
            'creates' => AuditLog::where('action', AuditLog::ACTION_CREATE)->count(),
            'updates' => AuditLog::where('action', AuditLog::ACTION_UPDATE)->count(),
        ];

        $users   = User::zelabsTeam()->orderBy('name')->get();
        $actions = [
            AuditLog::ACTION_CREATE, AuditLog::ACTION_UPDATE,
            AuditLog::ACTION_DELETE, AuditLog::ACTION_STATUS_CHANGE,
            AuditLog::ACTION_LOGIN,  AuditLog::ACTION_LOGOUT,
        ];

        $selectedLog = $this->selectedId ? AuditLog::with('user')->find($this->selectedId) : null;

        return view('livewire.audit.audit-index', compact('logs', 'stats', 'users', 'actions', 'selectedLog'));
    }
}
