<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'client_id',
    'store_id',
    'shopify_order_id',
    'status',
    'total',
    'customer_name',
    'customer_phone',
    'customer_address',
    'customer_city',
    'customer_country',
    'assigned_closer_id',
    'assigned_delivery_id',
    'notes',
])]
class Order extends Model
{
    use HasAuditTrail;

    // =========================================================================
    // Constantes de statuts - à utiliser partout pour éviter les chaînes brutes
    // =========================================================================
    public const STATUS_NEW              = 'Nouvelle';
    public const STATUS_PENDING          = 'En attente';
    public const STATUS_CLOSING          = 'En cours de closing';
    public const STATUS_CONFIRMED        = 'Confirmée';
    public const STATUS_REFUSED          = 'Refusée';
    public const STATUS_PREPARED         = 'Préparée';
    public const STATUS_SHIPPED          = 'Expédiée';
    public const STATUS_IN_DELIVERY      = 'En livraison';
    public const STATUS_DELIVERED        = 'Livrée';
    public const STATUS_RETURNED         = 'Retournée';
    public const STATUS_CANCELLED        = 'Annulée';
    public const STATUS_FAILED_DELIVERY  = 'Échec de livraison';
    public const STATUS_HIJACKED         = 'Détournée';

    public const ALL_STATUSES = [
        self::STATUS_NEW,
        self::STATUS_PENDING,
        self::STATUS_CLOSING,
        self::STATUS_CONFIRMED,
        self::STATUS_REFUSED,
        self::STATUS_PREPARED,
        self::STATUS_SHIPPED,
        self::STATUS_IN_DELIVERY,
        self::STATUS_DELIVERED,
        self::STATUS_RETURNED,
        self::STATUS_CANCELLED,
        self::STATUS_FAILED_DELIVERY,
        self::STATUS_HIJACKED,
    ];

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Le client marchand propriétaire de cette commande
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * La boutique (Store) depuis laquelle provient cette commande
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Les produits inclus dans cette commande
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * La livraison associée à cette commande (1 commande → 1 livraison max)
     */
    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    /**
     * L'agent de closing assigné à cette commande.
     * withDefault() évite les erreurs si l'agent a été supprimé.
     */
    public function closer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_closer_id')->withDefault([
            'name' => 'Non assigné',
        ]);
    }

    /**
     * L'agent de livraison assigné à cette commande.
     */
    public function deliveryAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_delivery_id')->withDefault([
            'name' => 'Non assigné',
        ]);
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Filtre par statut exact
     */
    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Commandes livrées avec succès
     */
    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DELIVERED);
    }

    /**
     * Commandes en cours de traitement (closing, préparation, expédition)
     */
    public function scopeInProgress(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_CLOSING,
            self::STATUS_CONFIRMED,
            self::STATUS_PREPARED,
            self::STATUS_SHIPPED,
            self::STATUS_IN_DELIVERY,
        ]);
    }

    /**
     * Commandes annulées ou refusées
     */
    public function scopeCancelled(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_CANCELLED,
            self::STATUS_REFUSED,
        ]);
    }

    /**
     * Commandes pour un client spécifique
     */
    public function scopeForClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * Commandes d'un pays spécifique
     */
    public function scopeForCountry(Builder $query, string $country): Builder
    {
        return $query->where('customer_country', $country);
    }

    // =========================================================================
    // Accessors calculés
    // =========================================================================

    /**
     * Vérifie si la commande est dans un état final (terminée, annulée, etc.)
     */
    public function getIsClosedAttribute(): bool
    {
        return in_array($this->status, [
            self::STATUS_DELIVERED,
            self::STATUS_RETURNED,
            self::STATUS_CANCELLED,
            self::STATUS_REFUSED,
            self::STATUS_FAILED_DELIVERY,
            self::STATUS_HIJACKED,
        ]);
    }
}
