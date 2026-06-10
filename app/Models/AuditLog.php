<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'action', 'auditable_type', 'auditable_id', 'old_values', 'new_values'])]
class AuditLog extends Model
{
    // audit_logs n'a pas de colonne updated_at (uniquement created_at)
    public const UPDATED_AT = null;

    // =========================================================================
    // Constantes d'actions
    // =========================================================================
    public const ACTION_CREATE        = 'create';
    public const ACTION_UPDATE        = 'update';
    public const ACTION_DELETE        = 'delete';
    public const ACTION_STATUS_CHANGE = 'status_change';
    public const ACTION_LOGIN         = 'login';
    public const ACTION_LOGOUT        = 'logout';

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * L'utilisateur qui a effectué l'action journalisée.
     * withDefault() pour les actions système sans utilisateur connecté.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Système',
        ]);
    }

    /**
     * Le modèle concerné par cette entrée de journal (relation polymorphe).
     * Fonctionne pour Order, Client, Product, Stock, Delivery, etc.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Journaux d'une action spécifique
     */
    public function scopeOfAction(Builder $query, string $action): Builder
    {
        return $query->where('action', $action);
    }

    /**
     * Journaux concernant un modèle et un ID spécifiques
     */
    public function scopeForModel(Builder $query, string $type, int $id): Builder
    {
        return $query->where('auditable_type', $type)
                     ->where('auditable_id', $id);
    }

    /**
     * Journaux d'un utilisateur spécifique
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Journaux récents en premier
     */
    public function scopeRecent(Builder $query, int $limit = 50): Builder
    {
        return $query->orderByDesc('created_at')->limit($limit);
    }
}
