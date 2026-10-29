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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value');
            $table->string('type')->default('string'); // string, integer, float, boolean
            $table->string('group')->default('general'); // general, commissions, etc.
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insérer les commissions par défaut
        DB::table('settings')->insert([
            [
                'key' => 'commission_zelabs',
                'value' => '4000',
                'type' => 'integer',
                'group' => 'commissions',
                'description' => 'Commission Zelabs par produit livré (FCFA)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_closer',
                'value' => '1000',
                'type' => 'integer',
                'group' => 'commissions',
                'description' => 'Commission pour les closeurs par commande livrée (FCFA)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_delivery',
                'value' => '1500',
                'type' => 'integer',
                'group' => 'commissions',
                'description' => 'Commission pour les livreurs par livraison effectuée (FCFA)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
