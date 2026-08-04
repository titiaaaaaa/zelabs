<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Les administrateurs et les agents de closing peuvent lister les clients
        return $user->isAdmin() || $user->isClosingAgent();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Client $client): bool
    {
        // Un utilisateur interne (hors agent de livraison) ou le client lui-même associé à ce compte
        if ($user->isAdmin() || $user->isClosingAgent()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $client->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Client $client): bool
    {
        // Admin ou le client lui-même pour ses propres infos
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isClient() && $user->client_id === $client->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Client $client): bool
    {
        return $user->isAdmin();
    }
}
