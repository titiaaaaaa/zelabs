<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First migrate existing client data to stores to prevent data loss
        $clients = DB::table('clients')
            ->whereNotNull('shopify_shop_url')
            ->orWhereNotNull('shopify_access_token')
            ->get();
            
        foreach ($clients as $client) {
            DB::table('stores')->insert([
                'client_id' => $client->id,
                'name' => 'Boutique Principale - ' . $client->name,
                'shopify_shop_url' => $client->shopify_shop_url,
                'shopify_access_token' => $client->shopify_access_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['shopify_shop_url', 'shopify_access_token']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('store_id')->nullable()->after('client_id')->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->dropColumn('store_id');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('shopify_shop_url')->nullable();
            $table->string('shopify_access_token')->nullable();
        });
    }
};
