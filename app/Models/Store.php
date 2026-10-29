<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'shopify_shop_url',
        'shopify_access_token',
        'google_sheet_url',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'shopify_access_token' => 'encrypted',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault([
            'name' => 'Admin',
        ]);
    }

    /**
     * Vérifie si la boutique a été créée par un client
     */
    public function isCreatedByClient(): bool
    {
        return $this->created_by === null;
    }

    /**
     * Vérifie si l'utilisateur peut modifier cette boutique
     */
    public function canBeEditedBy(User $user): bool
    {
        // Un administrateur peut tout modifier
        if ($user->isAdmin()) {
            return true;
        }

        // Un client peut modifier les boutiques qui lui appartiennent
        if ($user->isClient()) {
            return (int) $this->client_id === (int) $user->client_id;
        }

        return false;
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
