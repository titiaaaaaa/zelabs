<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;

class StockMovementPolicy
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
    public function view(User $user, StockMovement $movement): bool
    {
        if ($user->isZelabsTeam()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $movement->product->client_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isClosingAgent();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StockMovement $movement): bool
    {
        // Les mouvements de stock sont des enregistrements d'audit immuables
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StockMovement $movement): bool
    {
        // Les mouvements de stock ne peuvent pas être supprimés
        return false;
    }
}
