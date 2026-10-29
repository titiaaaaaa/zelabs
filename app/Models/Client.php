<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['name', 'email', 'phone', 'address', 'status'])]
class Client extends Model
{
    use HasAuditTrail;

    // =========================================================================
    // Constantes de statut
    // =========================================================================
    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';

    // =========================================================================
    // Relations Eloquent
    // =========================================================================

    /**
     * Utilisateurs (comptes de connexion) associés à ce client marchand
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Produits appartenant à ce client
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Boutiques (Stores) appartenant à ce client
     */
    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    /**
     * Commandes passées pour ce client
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Agents de closing assignés à ce client (relation many-to-many)
     * Un client peut avoir plusieurs closeurs, un closeur peut gérer plusieurs clients.
     */
    public function closingAgents(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'client_closing_agent',
            'client_id',
            'closing_agent_id'
        );
    }

    /**
     * Livraisons de ce client (via ses commandes) - HasManyThrough
     * Client → Orders → Deliveries
     */
    public function deliveries(): HasManyThrough
    {
        return $this->hasManyThrough(
            Delivery::class,  // Modèle final
            Order::class,     // Modèle intermédiaire
            'client_id',      // Clé étrangère sur orders
            'order_id',       // Clé étrangère sur deliveries
            'id',             // Clé locale sur clients
            'id'              // Clé locale sur orders
        );
    }

    // =========================================================================
    // Scopes locaux
    // =========================================================================

    /**
     * Clients actifs uniquement
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Clients avec au moins une boutique
     */
    public function scopeWithStores(Builder $query): Builder
    {
        return $query->whereHas('stores');
    }

    /**
     * Clients ayant au moins une boutique connectée à Shopify
     */
    public function scopeWithShopify(Builder $query): Builder
    {
        return $query->whereHas('stores', function (Builder $q) {
            $q->whereNotNull('shopify_shop_url')->where('shopify_shop_url', '!=', '');
        });
    }
}
