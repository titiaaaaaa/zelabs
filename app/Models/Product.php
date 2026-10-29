<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['client_id', 'sku', 'name', 'category', 'description', 'price'])]
class Product extends Model
{
    use HasAuditTrail;

    // =========================================================================
    // Casts Eloquent
    // =========================================================================
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Le client marchand propriétaire de ce produit
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withDefault([
            'name' => 'Client inconnu',
        ]);
    }

    /**
     * L'entrée de stock actuelle de ce produit (1 produit = 1 stock)
     */
    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class);
    }

    /**
     * Historique de tous les mouvements de stock de ce produit
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('created_at');
    }

    /**
     * Lignes de commandes contenant ce produit
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Boutiques exposant ce produit
     */
    public function stores(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Store::class);
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Produits avec un stock faible (en dessous du seuil d'alerte)
     */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereHas('stock', function (Builder $q) {
            $q->where('quantity', '>', 0)
              ->whereColumn('quantity', '<=', 'alert_threshold');
        });
    }

    /**
     * Produits d'un client spécifique
     */
    public function scopeForClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * Produits affectés à une boutique appartenant au client.
     */
    public function scopeForClientStore(Builder $query, int $clientId): Builder
    {
        return $query
            ->where('client_id', $clientId)
            ->whereHas('stores', function (Builder $storeQuery) use ($clientId) {
                $storeQuery->where('client_id', $clientId);
            });
    }

    /**
     * Produits d'une catégorie spécifique
     */
    public function scopeInCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Produits qui sont dans au moins une boutique active
     */
    public function scopeInActiveStores(Builder $query): Builder
    {
        return $query->whereHas('stores');
    }

    // =========================================================================
    // Accessors calculés
    // =========================================================================

    /**
     * Indique si le stock est faible (pour les vues Blade)
     */
    public function getIsLowStockAttribute(): bool
    {
        if (!$this->stock) {
            return false;
        }

        return $this->stock->quantity <= $this->stock->alert_threshold;
    }

    /**
     * Quantité disponible en stock (raccourci pratique)
     */
    public function getAvailableQuantityAttribute(): int
    {
        return $this->stock?->quantity ?? 0;
    }
}
