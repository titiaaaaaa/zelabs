<?php

namespace App\Livewire\Users;

use App\Models\Client;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Utilisateurs')]
class UserList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public ?int $selectedUserId = null;

    public array $form = [
        'name'      => '',
        'email'     => '',
        'password'  => '',
        'role'      => User::ROLE_CLOSING_AGENT,
        'client_id' => '',
        'phone'     => '',
        'status'    => User::STATUS_ACTIVE,
    ];

    protected function rules(): array
    {
        $emailUnique = $this->selectedUserId
            ? 'unique:users,email,' . $this->selectedUserId
            : 'unique:users,email';

        return [
            'form.name'      => 'required|string|max:255',
            'form.email'     => "required|email|{$emailUnique}",
            'form.password'  => $this->selectedUserId ? 'nullable|min:8' : 'required|min:8',
            'form.role'      => 'required|in:' . implode(',', User::ROLES),
            'form.client_id' => 'nullable|exists:clients,id',
            'form.phone'     => 'nullable|string|max:50',
            'form.status'    => 'required|in:active,inactive',
        ];
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingRoleFilter(): void { $this->resetPage(); }

    public function openCreateModal(): void
    {
        $this->reset('form', 'selectedUserId');
        $this->form['role']   = User::ROLE_CLOSING_AGENT;
        $this->form['status'] = User::STATUS_ACTIVE;
        $this->showModal = true;
    }

    public function editUser(int $id): void
    {
        $user = User::findOrFail($id);
        $this->form = [
            'name'      => $user->name,
            'email'     => $user->email,
            'password'  => '',
            'role'      => $user->role,
            'client_id' => $user->client_id ?? '',
            'phone'     => $user->phone ?? '',
            'status'    => $user->status,
        ];
        $this->selectedUserId = $id;
        $this->showModal = true;
    }

    public function saveUser(): void
    {
        $this->validate();

        $data = array_filter($this->form, fn($v) => $v !== '');

        // Ne pas écraser le mot de passe si vide lors d'une édition
        if ($this->selectedUserId && empty($data['password'])) {
            unset($data['password']);
        }

        // Nettoyer client_id si pas un client
        if (($data['role'] ?? '') !== User::ROLE_CLIENT) {
            $data['client_id'] = null;
        }

        if ($this->selectedUserId) {
            User::findOrFail($this->selectedUserId)->update($data);
            session()->flash('success', 'Utilisateur mis à jour.');
        } else {
            User::create($data);
            session()->flash('success', 'Utilisateur créé.');
        }

        $this->showModal = false;
        $this->reset('form', 'selectedUserId');
    }

    public function toggleStatus(int $id): void
    {
        $user = User::findOrFail($id);
        // Empêcher de désactiver son propre compte
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas désactiver votre propre compte.');
            return;
        }
        $user->update([
            'status' => $user->status === User::STATUS_ACTIVE
                ? User::STATUS_INACTIVE
                : User::STATUS_ACTIVE,
        ]);
    }

    public function deleteUser(int $id): void
    {
        if ($id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return;
        }
        User::findOrFail($id)->delete();
        session()->flash('success', 'Utilisateur supprimé.');
    }

    public function getRoleLabel(string $role): string
    {
        return match($role) {
            User::ROLE_ADMIN          => 'Administrateur',
            User::ROLE_CLOSING_AGENT  => 'Agent Closing',
            User::ROLE_DELIVERY_AGENT => 'Agent Livraison',
            User::ROLE_CLIENT         => 'Client',
            default => $role,
        };
    }

    public function getRoleColor(string $role): string
    {
        return match($role) {
            User::ROLE_ADMIN          => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
            User::ROLE_CLOSING_AGENT  => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
            User::ROLE_DELIVERY_AGENT => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            User::ROLE_CLIENT         => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
            default => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
        };
    }

    public function render()
    {
        $users = User::with('client')
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->when($this->roleFilter, fn($q) => $q->where('role', $this->roleFilter))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        $stats = [
            'total'    => User::count(),
            'team'     => User::zelabsTeam()->count(),
            'active'   => User::active()->count(),
            'clients'  => User::withRole(User::ROLE_CLIENT)->count(),
        ];

        $clients = Client::active()->orderBy('name')->get();

        return view('livewire.users.user-list', compact('users', 'stats', 'clients'));
    }
}
