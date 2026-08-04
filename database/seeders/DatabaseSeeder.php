<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic demo data.
     */
    public function run(): void
    {
        // Désactiver temporairement les triggers d'audit pour le seeding
        $this->command->info('🌱 Démarrage du seeding ZLMS...');

        // =====================================================================
        // 1. CLIENTS MARCHANDS
        // =====================================================================
        $this->command->info('→ Création des clients marchands...');

        $client1 = Client::create([
            'name'   => 'Adinkra Fashion CI',
            'email'  => 'contact@adinkra-ci.com',
            'phone'  => '+22507000001',
            'address' => '15 Boulevard Lagunaire, Plateau',
            'status' => Client::STATUS_ACTIVE,
        ]);

        $client2 = Client::create([
            'name'   => 'TechMall Dakar',
            'email'  => 'info@techmall-dakar.sn',
            'phone'  => '+221700000002',
            'address' => 'Rue Carnot, Plateau, Dakar',
            'status' => Client::STATUS_ACTIVE,
        ]);

        // =====================================================================
        // 2. UTILISATEURS PAR RÔLES
        // =====================================================================
        $this->command->info('→ Création des utilisateurs...');

        // Admin Zelabs
        $admin = User::create([
            'name'     => 'Admin Zelabs',
            'email'    => 'admin@zelabs.com',
            'password' => bcrypt('password'),
            'role'     => User::ROLE_ADMIN,
            'status'   => User::STATUS_ACTIVE,
        ]);

        // Agents de closing
        $closer1 = User::create([
            'name'     => 'Aminata Bah',
            'email'    => 'aminata.bah@zelabs.com',
            'password' => bcrypt('password'),
            'role'     => User::ROLE_CLOSING_AGENT,
            'status'   => User::STATUS_ACTIVE,
        ]);

        $closer2 = User::create([
            'name'     => 'Seydou Coulibaly',
            'email'    => 'seydou.coulibaly@zelabs.com',
            'password' => bcrypt('password'),
            'role'     => User::ROLE_CLOSING_AGENT,
            'status'   => User::STATUS_ACTIVE,
        ]);

        // Agents de livraison
        $driver1 = User::create([
            'name'     => 'Moussa Traoré',
            'email'    => 'moussa.traore@zelabs.com',
            'password' => bcrypt('password'),
            'role'     => User::ROLE_DELIVERY_AGENT,
            'status'   => User::STATUS_ACTIVE,
        ]);

        $driver2 = User::create([
            'name'     => 'Ibrahima Diallo',
            'email'    => 'ibrahima.diallo@zelabs.com',
            'password' => bcrypt('password'),
            'role'     => User::ROLE_DELIVERY_AGENT,
            'status'   => User::STATUS_ACTIVE,
        ]);

        // Comptes clients marchands
        $clientUser1 = User::create([
            'name'      => 'Kwame Adinkra',
            'email'     => 'kwame@adinkra-ci.com',
            'password'  => bcrypt('password'),
            'role'      => User::ROLE_CLIENT,
            'client_id' => $client1->id,
            'status'    => User::STATUS_ACTIVE,
        ]);

        $clientUser2 = User::create([
            'name'      => 'Fatou Ndiaye',
            'email'     => 'fatou@techmall-dakar.sn',
            'password'  => bcrypt('password'),
            'role'      => User::ROLE_CLIENT,
            'client_id' => $client2->id,
            'status'    => User::STATUS_ACTIVE,
        ]);

        // =====================================================================
        // 3. PRODUITS
        // =====================================================================
        $this->command->info('→ Création des produits...');

        $products1 = [
            ['sku' => 'ADFCI-001', 'name' => 'Robe Wax Premium', 'category' => 'Vêtements', 'price' => 25000],
            ['sku' => 'ADFCI-002', 'name' => 'Chemise Bogolan Homme', 'category' => 'Vêtements', 'price' => 18000],
            ['sku' => 'ADFCI-003', 'name' => 'Pagne Kente 6 yards', 'category' => 'Tissu', 'price' => 35000],
            ['sku' => 'ADFCI-004', 'name' => 'Sac à main Raphia', 'category' => 'Accessoires', 'price' => 12000],
            ['sku' => 'ADFCI-005', 'name' => 'Bracelet Perles Multicolore', 'category' => 'Bijoux', 'price' => 5000],
        ];

        $createdProducts1 = [];
        foreach ($products1 as $data) {
            $product = Product::create(array_merge($data, ['client_id' => $client1->id]));
            $createdProducts1[] = $product;

            // Stock initial
            $qty = rand(30, 200);
            Stock::create([
                'product_id'      => $product->id,
                'quantity'        => $qty,
                'alert_threshold' => 10,
                'location'        => 'Zone A-' . rand(1, 20),
            ]);

            // Mouvement de stock initial
            StockMovement::create([
                'product_id'     => $product->id,
                'user_id'        => $closer1->id,
                'type'           => StockMovement::TYPE_IN,
                'quantity'       => $qty,
                'reference_type' => null,
                'reference_id'   => null,
                'notes'          => 'Stock initial - Seeder',
            ]);
        }

        $products2 = [
            ['sku' => 'TMD-001', 'name' => 'Smartphone Galaxy A54', 'category' => 'Téléphones', 'price' => 195000],
            ['sku' => 'TMD-002', 'name' => 'Ecouteurs Bluetooth JBL', 'category' => 'Audio', 'price' => 32000],
            ['sku' => 'TMD-003', 'name' => 'Chargeur Rapide 65W', 'category' => 'Accessoires', 'price' => 15000],
            ['sku' => 'TMD-004', 'name' => 'Coque Protection iPhone 14', 'category' => 'Accessoires', 'price' => 8000],
        ];

        $createdProducts2 = [];
        foreach ($products2 as $data) {
            $product = Product::create(array_merge($data, ['client_id' => $client2->id]));
            $createdProducts2[] = $product;

            $qty = rand(10, 80);
            Stock::create([
                'product_id'      => $product->id,
                'quantity'        => $qty,
                'alert_threshold' => 5,
                'location'        => 'Zone B-' . rand(1, 10),
            ]);

            StockMovement::create([
                'product_id'     => $product->id,
                'user_id'        => $closer1->id,
                'type'           => StockMovement::TYPE_IN,
                'quantity'       => $qty,
                'reference_type' => null,
                'reference_id'   => null,
                'notes'          => 'Stock initial - Seeder',
            ]);
        }

        // =====================================================================
        // 4. COMMANDES & LIVRAISONS
        // =====================================================================
        $this->command->info('→ Création des commandes...');

        $customerNames    = ['Awa Kouyaté', 'Mamadou Diarra', 'Yéva Koffi', 'Rokhaya Ndiaye', 'Pascal Zongo', 'Fatoumata Koné', 'Chidi Okeke', 'Amara Camara'];
        $customerCities   = ['Abidjan', 'Bouaké', 'Dakar', 'Saint-Louis', 'Lomé', 'Cotonou', 'Accra', 'Bamako'];
        $customerCountries = ['Côte d\'Ivoire', 'Côte d\'Ivoire', 'Sénégal', 'Sénégal', 'Togo', 'Bénin', 'Ghana', 'Mali'];

        $statuses = [
            Order::STATUS_NEW, Order::STATUS_CLOSING, Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARED, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED,
            Order::STATUS_RETURNED, Order::STATUS_REFUSED,
        ];

        $orders = [];
        for ($i = 0; $i < 20; $i++) {
            $custIndex = array_rand($customerNames);
            $status    = $statuses[array_rand($statuses)];
            $product   = $createdProducts1[array_rand($createdProducts1)];
            $qty       = rand(1, 3);
            $price     = $product->price;

            $order = Order::create([
                'client_id'          => $client1->id,
                'shopify_order_id'   => 'SH-' . str_pad($i + 1001, 6, '0', STR_PAD_LEFT),
                'status'             => $status,
                'total'              => $qty * $price,
                'customer_name'      => $customerNames[$custIndex],
                'customer_phone'     => '+225' . str_pad(rand(1000000, 9999999), 8, '0', STR_PAD_LEFT),
                'customer_address'   => rand(1, 999) . ' Rue ' . ['de la Paix', 'du Commerce', 'Nationale'][rand(0, 2)],
                'customer_city'      => $customerCities[$custIndex % count($customerCities)],
                'customer_country'   => $customerCountries[$custIndex % count($customerCountries)],
                'assigned_closer_id' => rand(0, 1) ? $closer1->id : $closer2->id,
                'notes'              => rand(0, 1) ? 'Livraison express demandée' : null,
            ]);

            // Ligne de commande (bypass l'observer OrderItem::booted pour le seeding)
            DB::table('order_items')->insert([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $qty,
                'price'      => $price,
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now(),
            ]);

            // Livraison pour les commandes expédiées ou livrées
            if (in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_IN_DELIVERY, Order::STATUS_DELIVERED, Order::STATUS_RETURNED])) {
                $deliveryStatus = match ($status) {
                    Order::STATUS_DELIVERED => Delivery::STATUS_DELIVERED,
                    Order::STATUS_RETURNED  => Delivery::STATUS_RETURNED,
                    default                 => Delivery::STATUS_IN_PROGRESS,
                };

                Delivery::create([
                    'order_id'            => $order->id,
                    'delivery_agent_id'   => rand(0, 1) ? $driver1->id : $driver2->id,
                    'status'              => $deliveryStatus,
                    'shipping_fee'        => rand(1000, 5000),
                    'cod_amount_collected' => $deliveryStatus === Delivery::STATUS_DELIVERED ? $qty * $price : 0,
                    'delivered_at'        => $deliveryStatus === Delivery::STATUS_DELIVERED ? now()->subDays(rand(1, 10)) : null,
                    'returned_at'         => $deliveryStatus === Delivery::STATUS_RETURNED ? now()->subDays(rand(1, 5)) : null,
                ]);
            }

            $orders[] = $order;
        }

        // 10 commandes pour le client 2
        for ($i = 0; $i < 10; $i++) {
            $custIndex = array_rand($customerNames);
            $status    = $statuses[array_rand($statuses)];
            $product   = $createdProducts2[array_rand($createdProducts2)];
            $qty       = 1;

            Order::create([
                'client_id'          => $client2->id,
                'shopify_order_id'   => 'TMD-' . str_pad($i + 2001, 6, '0', STR_PAD_LEFT),
                'status'             => $status,
                'total'              => $qty * $product->price,
                'customer_name'      => $customerNames[$custIndex],
                'customer_phone'     => '+221' . str_pad(rand(1000000, 9999999), 9, '0', STR_PAD_LEFT),
                'customer_address'   => rand(1, 999) . ' Rue Carnot',
                'customer_city'      => 'Dakar',
                'customer_country'   => 'Sénégal',
                'assigned_closer_id' => $closer1->id,
            ]);
        }

        $this->command->info('✅ Seeding terminé avec succès!');
        $this->command->table(
            ['Entité', 'Nombre créé'],
            [
                ['Clients marchands', 2],
                ['Utilisateurs', 7],
                ['Produits', count($products1) + count($products2)],
                ['Commandes', 30],
            ]
        );
        $this->command->info('');
        $this->command->info('🔑 Comptes de connexion :');
        $this->command->info('   admin@zelabs.com         | password  (Administrateur)');
        $this->command->info('   aminata.bah@zelabs.com   | password  (Agent closing)');
        $this->command->info('   moussa.traore@zelabs.com | password  (Agent livraison)');
        $this->command->info('   kwame@adinkra-ci.com     | password  (Client marchand 1)');
        $this->command->info('   fatou@techmall-dakar.sn  | password  (Client marchand 2)');
    }
}
