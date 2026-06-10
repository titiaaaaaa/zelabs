<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'quantity', 'alert_threshold', 'location'])]
class Stock extends Model
{
    use HasAuditTrail;

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Le produit auquel appartient ce stock
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Stocks dont la quantité est inférieure ou égale au seuil d'alerte
     */
    public function scopeLow(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<=', 'alert_threshold');
    }

    /**
     * Stocks vides (quantité = 0)
     */
    public function scopeEmpty(Builder $query): Builder
    {
        return $query->where('quantity', 0);
    }

    // =========================================================================
    // Méthodes métier
    // =========================================================================

    /**
     * Incrémente la quantité disponible et persiste le changement
     */
    public function addQuantity(int $amount): self
    {
        $this->increment('quantity', $amount);
        return $this;
    }

    /**
     * Décrémente la quantité disponible.
     * Lève une exception si la quantité devient négative.
     *
     * @throws \LogicException
     */
    public function removeQuantity(int $amount): self
    {
        if ($this->quantity < $amount) {
            throw new \LogicException(
                "Stock insuffisant pour le produit #{$this->product_id}. "
                . "Disponible : {$this->quantity}, Demandé : {$amount}"
            );
        }

        $this->decrement('quantity', $amount);
        return $this;
    }

    /**
     * Vérifie si le stock est faible
     */
    public function isLow(): bool
    {
        return $this->quantity <= $this->alert_threshold;
    }

    /**
     * Vérifie si le stock est vide
     */
    public function isEmpty(): bool
    {
        return $this->quantity === 0;
    }
}
