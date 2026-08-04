<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private Client $client1;
    private Client $client2;
    
    private User $admin;
    private User $clientUser1;
    private User $clientUser2;
    private User $closingAgent;
    private User $deliveryAgent;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer deux clients marchands
        $this->client1 = Client::create([
            'name' => 'Marchand 1',
            'email' => 'marchand1@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);

        $this->client2 = Client::create([
            'name' => 'Marchand 2',
            'email' => 'marchand2@example.com',
            'status' => Client::STATUS_ACTIVE,
        ]);

        // Créer les utilisateurs avec différents rôles
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@zelabs.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->clientUser1 = User::create([
            'name' => 'User Client 1',
            'email' => 'client1@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_CLIENT,
            'client_id' => $this->client1->id,
        ]);

        $this->clientUser2 = User::create([
            'name' => 'User Client 2',
            'email' => 'client2@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_CLIENT,
            'client_id' => $this->client2->id,
        ]);

        $this->closingAgent = User::create([
            'name' => 'Closing Agent',
            'email' => 'closer@zelabs.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_CLOSING_AGENT,
        ]);

        $this->deliveryAgent = User::create([
            'name' => 'Delivery Agent',
            'email' => 'driver@zelabs.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_DELIVERY_AGENT,
        ]);
    }

    /**
     * Test ClientPolicy
     */
    public function test_client_policy(): void
    {
        // Admin
        $this->assertTrue($this->admin->can('viewAny', Client::class));
        $this->assertTrue($this->admin->can('view', $this->client1));
        $this->assertTrue($this->admin->can('create', Client::class));
        $this->assertTrue($this->admin->can('update', $this->client1));
        $this->assertTrue($this->admin->can('delete', $this->client1));

        // ClientUser1
        $this->assertFalse($this->clientUser1->can('viewAny', Client::class));
        $this->assertTrue($this->clientUser1->can('view', $this->client1));
        $this->assertFalse($this->clientUser1->can('view', $this->client2));
        $this->assertFalse($this->clientUser1->can('create', Client::class));
        $this->assertTrue($this->clientUser1->can('update', $this->client1));
        $this->assertFalse($this->clientUser1->can('update', $this->client2));
        $this->assertFalse($this->clientUser1->can('delete', $this->client1));

        // ClosingAgent
        $this->assertTrue($this->closingAgent->can('viewAny', Client::class));
        $this->assertTrue($this->closingAgent->can('view', $this->client1));
        $this->assertFalse($this->closingAgent->can('create', Client::class));
        $this->assertFalse($this->closingAgent->can('update', $this->client1));
        $this->assertFalse($this->closingAgent->can('delete', $this->client1));
    }

    /**
     * Test ProductPolicy
     */
    public function test_product_policy(): void
    {
        $product1 = Product::create([
            'client_id' => $this->client1->id,
            'sku' => 'PROD-1',
            'name' => 'Produit 1',
            'price' => 10.00,
        ]);

        // Admin
        $this->assertTrue($this->admin->can('view', $product1));
        $this->assertTrue($this->admin->can('create', Product::class));
        $this->assertTrue($this->admin->can('update', $product1));
        $this->assertTrue($this->admin->can('delete', $product1));

        // ClientUser1 (propriétaire)
        $this->assertTrue($this->clientUser1->can('view', $product1));
        $this->assertTrue($this->clientUser1->can('create', Product::class));
        $this->assertTrue($this->clientUser1->can('update', $product1));
        $this->assertTrue($this->clientUser1->can('delete', $product1));

        // ClientUser2 (non-propriétaire)
        $this->assertFalse($this->clientUser2->can('view', $product1));
        $this->assertFalse($this->clientUser2->can('update', $product1));
        $this->assertFalse($this->clientUser2->can('delete', $product1));

        // ClosingAgent
        $this->assertTrue($this->closingAgent->can('view', $product1));
        $this->assertTrue($this->closingAgent->can('create', Product::class));
        $this->assertTrue($this->closingAgent->can('update', $product1));
        $this->assertTrue($this->closingAgent->can('delete', $product1));
    }

    /**
     * Test OrderPolicy
     */
    public function test_order_policy(): void
    {
        $order1 = Order::create([
            'client_id' => $this->client1->id,
            'customer_name' => 'Destinataire 1',
            'customer_phone' => '123456789',
            'customer_address' => '123 Rue Principale',
            'customer_country' => 'Sénégal',
            'status' => Order::STATUS_NEW,
            'total' => 100.00,
        ]);

        // Admin
        $this->assertTrue($this->admin->can('view', $order1));
        $this->assertTrue($this->admin->can('update', $order1));
        $this->assertTrue($this->admin->can('delete', $order1));

        // ClientUser1
        $this->assertTrue($this->clientUser1->can('view', $order1));
        $this->assertTrue($this->clientUser1->can('update', $order1));
        $this->assertFalse($this->clientUser1->can('delete', $order1));

        // ClientUser2
        $this->assertFalse($this->clientUser2->can('view', $order1));
        $this->assertFalse($this->clientUser2->can('update', $order1));

        // ClosingAgent
        $this->assertTrue($this->closingAgent->can('view', $order1));
        $this->assertTrue($this->closingAgent->can('update', $order1));
        $this->assertFalse($this->closingAgent->can('delete', $order1));

        // DeliveryAgent
        $this->assertFalse($this->deliveryAgent->can('view', $order1));
        $order1->assigned_delivery_id = $this->deliveryAgent->id;
        $order1->save();
        $this->assertTrue($this->deliveryAgent->can('view', $order1));
    }

    /**
     * Test StockPolicy
     */
    public function test_stock_policy(): void
    {
        $product1 = Product::create([
            'client_id' => $this->client1->id,
            'sku' => 'PROD-1',
            'name' => 'Produit 1',
            'price' => 10.00,
        ]);

        $stock1 = Stock::create([
            'product_id' => $product1->id,
            'quantity' => 100,
            'alert_threshold' => 10,
        ]);

        // Admin
        $this->assertTrue($this->admin->can('view', $stock1));
        $this->assertTrue($this->admin->can('update', $stock1));

        // ClosingAgent
        $this->assertTrue($this->closingAgent->can('view', $stock1));
        $this->assertTrue($this->closingAgent->can('update', $stock1));

        // ClientUser1
        $this->assertTrue($this->clientUser1->can('view', $stock1));
        $this->assertFalse($this->clientUser1->can('update', $stock1));

        // ClientUser2
        $this->assertFalse($this->clientUser2->can('view', $stock1));
    }
}
