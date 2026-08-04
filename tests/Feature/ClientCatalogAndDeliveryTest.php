<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Livewire\Users\UserList;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClientCatalogAndDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_only_sees_products_attached_to_its_store(): void
    {
        $client = Client::create([
            'name' => 'Client boutique',
            'email' => 'client-boutique@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);
        $otherClient = Client::create([
            'name' => 'Autre client',
            'email' => 'autre-client@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);

        $user = User::create([
            'name' => 'Compte client',
            'email' => 'compte-client@example.com',
            'password' => 'password',
            'role' => User::ROLE_CLIENT,
            'client_id' => $client->id,
            'email_verified_at' => now(),
        ]);

        $store = Store::create([
            'client_id' => $client->id,
            'name' => 'Boutique Shopify client',
            'shopify_shop_url' => 'https://client-shopify.example.com',
            'is_active' => true,
        ]);

        $visibleProduct = Product::create([
            'client_id' => $client->id,
            'sku' => 'CLIENT-VISIBLE',
            'name' => 'Produit visible',
            'price' => 5000,
        ]);
        $unassignedProduct = Product::create([
            'client_id' => $client->id,
            'sku' => 'CLIENT-HIDDEN',
            'name' => 'Produit non affecté',
            'price' => 6000,
        ]);
        $otherProduct = Product::create([
            'client_id' => $otherClient->id,
            'sku' => 'OTHER-CLIENT',
            'name' => 'Produit autre client',
            'price' => 7000,
        ]);

        $store->products()->attach($visibleProduct);

        $this->actingAs($user)
            ->get(route('products'))
            ->assertOk()
            ->assertSee('CLIENT-VISIBLE')
            ->assertDontSee('CLIENT-HIDDEN')
            ->assertDontSee('OTHER-CLIENT');
    }

    public function test_new_client_user_sees_products_from_the_clients_store_on_dashboard(): void
    {
        $client = Client::create([
            'name' => 'Client avec compte',
            'email' => 'client-compte@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);
        $store = Store::create([
            'client_id' => $client->id,
            'name' => 'Boutique du compte client',
            'shopify_shop_url' => 'https://compte-shopify.example.com',
            'is_active' => true,
        ]);
        $product = Product::create([
            'client_id' => $client->id,
            'sku' => 'ACCOUNT-PRODUCT',
            'name' => 'Produit du compte client',
            'price' => 9000,
        ]);
        $store->products()->attach($product);

        $admin = User::create([
            'name' => 'Administrateur utilisateurs',
            'email' => 'admin-users@example.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->set('form.name', 'Nouvel utilisateur client')
            ->set('form.email', 'nouveau-client@example.com')
            ->set('form.password', 'password123')
            ->set('form.role', User::ROLE_CLIENT)
            ->set('form.client_id', $client->id)
            ->set('form.status', User::STATUS_ACTIVE)
            ->call('saveUser')
            ->assertHasNoErrors();

        $clientUser = User::where('email', 'nouveau-client@example.com')->firstOrFail();

        $this->actingAs($clientUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Produit du compte client');
    }

    public function test_dashboard_refreshes_stats_after_a_change(): void
    {
        $client = Client::create([
            'name' => 'Client statistiques',
            'email' => 'client-stats@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);
        $admin = User::create([
            'name' => 'Administrateur statistiques',
            'email' => 'admin-stats@example.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        $dashboard = Livewire::actingAs($admin)
            ->test(Dashboard::class)
            ->assertSeeHtml('wire:poll.5s.visible="refreshDashboard"')
            ->assertSeeHtml('>0</h3>');

        Order::create([
            'client_id' => $client->id,
            'status' => Order::STATUS_IN_DELIVERY,
            'total' => 10000,
            'customer_name' => 'Destinataire test',
            'customer_phone' => '770000000',
            'customer_address' => 'Adresse test',
            'customer_city' => 'Dakar',
            'customer_country' => 'Sénégal',
        ]);

        $dashboard->call('refreshDashboard')
            ->assertSeeHtml('>1</h3>');
    }

    public function test_delivery_table_does_not_display_shipping_fee_or_cod_columns(): void
    {
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin-delivery@example.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('deliveries'))
            ->assertOk()
            ->assertDontSee('Frais envoi')
            ->assertDontSee('COD Collecté')
            ->assertDontSee('Montant COD collecté');
    }
}
