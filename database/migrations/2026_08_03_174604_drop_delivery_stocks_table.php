<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('delivery_stocks');
    }

    public function down(): void
    {
        Schema::create('delivery_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_agent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_by_closing_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('quantity_assigned')->default(0);
            $table->integer('quantity_remaining')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
