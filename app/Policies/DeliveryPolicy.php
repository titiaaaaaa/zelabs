<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;

class DeliveryPolicy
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
    public function view(User $user, Delivery $delivery): bool
    {
        if ($user->isAdmin() || $user->isClosingAgent()) {
            return true;
        }

        if ($user->isDeliveryAgent()) {
            return $user->id === $delivery->delivery_agent_id;
        }

        return $user->isClient() && $user->client_id === $delivery->order->client_id;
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
    public function update(User $user, Delivery $delivery): bool
    {
        if ($user->isAdmin() || $user->isClosingAgent()) {
            return true;
        }

        if ($user->isDeliveryAgent()) {
            return $user->id === $delivery->delivery_agent_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Delivery $delivery): bool
    {
        return $user->isAdmin();
    }
}
