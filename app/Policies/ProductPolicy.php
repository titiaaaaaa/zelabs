<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): bool
    {
        // Les membres de Zelabs peuvent voir tous les produits, les clients uniquement les leurs
        if ($user->isZelabsTeam()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $product->client_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin, agents de closing ou les marchands
        return $user->isAdmin() || $user->isClosingAgent() || $user->isClient();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        if ($user->isAdmin() || $user->isClosingAgent()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $product->client_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        if ($user->isAdmin() || $user->isClosingAgent()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $product->client_id;
    }
}
