<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'user_id', 'type', 'quantity', 'reference_type', 'reference_id', 'notes'])]
class StockMovement extends Model
{
    // stock_movements n'a pas de colonne updated_at
    public const UPDATED_AT = null;

    // =========================================================================
    // Constantes de types de mouvement
    // =========================================================================
    public const TYPE_IN         = 'in';         // Entrée manuelle ou réception
    public const TYPE_OUT        = 'out';        // Sortie manuelle ou expédition
    public const TYPE_ADJUSTMENT = 'adjustment'; // Correction d'inventaire

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'quantity'   => 'integer',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Le produit concerné par ce mouvement de stock
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * L'utilisateur ayant enregistré ce mouvement.
     * withDefault() évite les erreurs null si l'utilisateur a été supprimé.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Utilisateur supprimé',
        ]);
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Filtre les entrées de stock uniquement
     */
    public function scopeEntries(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_IN);
    }

    /**
     * Filtre les sorties de stock uniquement
     */
    public function scopeExits(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_OUT);
    }

    /**
     * Filtre les ajustements d'inventaire
     */
    public function scopeAdjustments(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_ADJUSTMENT);
    }

    /**
     * Filtre les mouvements liés à une référence polymorphe (ex: une commande)
     */
    public function scopeForReference(Builder $query, string $type, int $id): Builder
    {
        return $query->where('reference_type', $type)->where('reference_id', $id);
    }
}
