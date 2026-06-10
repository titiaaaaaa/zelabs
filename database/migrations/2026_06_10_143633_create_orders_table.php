<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('shopify_order_id')->nullable();
            $table->string('status')->default('Nouvelle'); // Nouvelle, En attente, En cours de closing, Confirmée, Refusée, Préparée, Expédiée, En livraison, Livrée, Retournée, Annulée, Échec de livraison, Détournée
            $table->decimal('total', 10, 2)->default(0.00);
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address');
            $table->string('customer_city')->nullable();
            $table->string('customer_country');
            $table->foreignId('assigned_closer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_delivery_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
