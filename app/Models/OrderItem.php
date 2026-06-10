<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'product_id', 'quantity', 'price'])]
class OrderItem extends Model
{
    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'price'    => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * La commande parente de cette ligne
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Le produit de cette ligne de commande.
     * withDefault() pour gérer le cas où le produit aurait été supprimé.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withDefault([
            'name'  => 'Produit supprimé',
            'price' => 0,
        ]);
    }

    // =========================================================================
    // Accessors calculés
    // =========================================================================

    /**
     * Montant total de cette ligne (quantité × prix unitaire)
     */
    public function getLineTotalAttribute(): float
    {
        return round($this->quantity * $this->price, 2);
    }
}
