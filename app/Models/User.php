<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'client_id', 'phone', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasAuditTrail;

    // =========================================================================
    // Constantes de rôles - utiliser ces constantes partout, jamais les chaînes brutes
    // =========================================================================
    public const ROLE_ADMIN          = 'admin';
    public const ROLE_ACCUEIL        = 'accueil';
    public const ROLE_CLOSING_AGENT  = 'closing_agent';
    public const ROLE_STOCK_MANAGER  = 'stock_manager';
    public const ROLE_DELIVERY_AGENT = 'delivery_agent';
    public const ROLE_CLIENT         = 'client';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_ACCUEIL,
        self::ROLE_CLOSING_AGENT,
        self::ROLE_STOCK_MANAGER,
        self::ROLE_DELIVERY_AGENT,
        self::ROLE_CLIENT,
    ];

    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // =========================================================================
    // Vérification des rôles
    // =========================================================================
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isAccueil(): bool
    {
        return $this->role === self::ROLE_ACCUEIL;
    }

    public function isClosingAgent(): bool
    {
        return $this->role === self::ROLE_CLOSING_AGENT;
    }

    public function isStockManager(): bool
    {
        return $this->role === self::ROLE_STOCK_MANAGER;
    }

    public function isDeliveryAgent(): bool
    {
        return $this->role === self::ROLE_DELIVERY_AGENT;
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }

    /**
     * Vérifie si l'utilisateur fait partie de l'équipe interne Zelabs
     * (tous les rôles sauf client)
     */
    public function isZelabsTeam(): bool
    {
        return $this->role !== self::ROLE_CLIENT;
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Le compte marchand associé à cet utilisateur (si rôle = client)
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withDefault([
            'name' => 'Client non défini',
        ]);
    }

    /**
     * Commandes dont cet utilisateur est l'agent de closing assigné
     */
    public function assignedClosingOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'assigned_closer_id');
    }

    /**
     * Clients assignés à cet agent de closing (relation many-to-many)
     * Si vide, le closeur voit toutes les commandes (pas de restriction).
     */
    public function assignedClients(): BelongsToMany
    {
        return $this->belongsToMany(
            Client::class,
            'client_closing_agent',
            'closing_agent_id',
            'client_id'
        );
    }

    /**
     * Livraisons dont cet utilisateur est l'agent de livraison
     */
    public function assignedDeliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'delivery_agent_id');
    }

    /**
     * Mouvements de stock enregistrés par cet utilisateur
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Entrées du journal d'audit créées par cet utilisateur
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // =========================================================================
    // Scopes locaux (filtres réutilisables via ->active(), ->withRole(...) etc.)
    // =========================================================================

    /**
     * Filtre les utilisateurs actifs uniquement
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Filtre par rôle
     */
    public function scopeWithRole(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }

    /**
     * Filtre uniquement les membres internes Zelabs (tous sauf clients)
     */
    public function scopeZelabsTeam(Builder $query): Builder
    {
        return $query->where('role', '!=', self::ROLE_CLIENT);
    }
}
