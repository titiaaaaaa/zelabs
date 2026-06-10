<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'delivery_agent_id',
    'status',
    'shipping_fee',
    'cod_amount_collected',
    'failed_reason',
    'returned_at',
    'delivered_at',
])]
class Delivery extends Model
{
    use HasAuditTrail;

    // =========================================================================
    // Constantes de statuts
    // =========================================================================
    public const STATUS_PENDING   = 'En attente';
    public const STATUS_IN_PROGRESS = 'En cours';
    public const STATUS_DELIVERED = 'Livrée';
    public const STATUS_RETURNED  = 'Retournée';
    public const STATUS_FAILED    = 'Échouée';

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'returned_at'          => 'datetime',
            'delivered_at'         => 'datetime',
            'shipping_fee'         => 'decimal:2',
            'cod_amount_collected' => 'decimal:2',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * La commande associée à cette livraison
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * L'agent de livraison responsable.
     * withDefault() pour gérer le cas où l'agent aurait été supprimé.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivery_agent_id')->withDefault([
            'name' => 'Agent non assigné',
        ]);
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Livraisons en attente
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Livraisons réussies
     */
    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DELIVERED);
    }

    /**
     * Livraisons ayant échoué ou retournées
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_FAILED, self::STATUS_RETURNED]);
    }

    /**
     * Livraisons assignées à un agent spécifique
     */
    public function scopeForAgent(Builder $query, int $agentId): Builder
    {
        return $query->where('delivery_agent_id', $agentId);
    }

    // =========================================================================
    // Accessors / méthodes métier
    // =========================================================================

    /**
     * Indique si la livraison a été effectivement complétée
     */
    public function isDelivered(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    /**
     * Indique si la livraison est en cours (en attente ou en route)
     */
    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_IN_PROGRESS]);
    }
}
