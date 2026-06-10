<?php

namespace App\Models;

use App\Traits\HasAuditTrail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['name', 'email', 'phone', 'address', 'status', 'shopify_shop_url', 'shopify_access_token'])]
#[Hidden(['shopify_access_token'])]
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
     * Commandes passées pour ce client
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Livraisons de ce client (via ses commandes) — HasManyThrough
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
     * Clients avec une boutique Shopify configurée
     */
    public function scopeWithShopify(Builder $query): Builder
    {
        return $query->whereNotNull('shopify_shop_url')
                     ->whereNotNull('shopify_access_token');
    }
}
