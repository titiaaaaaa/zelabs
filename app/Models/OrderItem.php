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

    protected static function booted(): void
    {
        static::created(function (OrderItem $item) {
            $stock = Stock::where('product_id', $item->product_id)->first();
            if ($stock) {
                $stock->removeQuantity($item->quantity);
                StockMovement::create([
                    'product_id' => $item->product_id,
                    'user_id' => auth()->id(),
                    'type' => StockMovement::TYPE_OUT,
                    'quantity' => $item->quantity,
                    'reference_type' => Order::class,
                    'reference_id' => $item->order_id,
                    'notes' => "Stock déduit (Création ligne de commande)",
                ]);
            }
        });

        static::deleted(function (OrderItem $item) {
            $order = $item->order;
            $cancelledStatuses = [Order::STATUS_CANCELLED, Order::STATUS_REFUSED, Order::STATUS_RETURNED, Order::STATUS_FAILED_DELIVERY];
            if ($order && !in_array($order->status, $cancelledStatuses)) {
                $stock = Stock::where('product_id', $item->product_id)->first();
                if ($stock) {
                    $stock->addQuantity($item->quantity);
                    StockMovement::create([
                        'product_id' => $item->product_id,
                        'user_id' => auth()->id(),
                        'type' => StockMovement::TYPE_IN,
                        'quantity' => $item->quantity,
                        'reference_type' => Order::class,
                        'reference_id' => $item->order_id,
                        'notes' => "Stock restitué (Suppression ligne de commande)",
                    ]);
                }
            }
        });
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
