<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table pivot : associe un client à un ou plusieurs agents de closing.
     */
    public function up(): void
    {
        Schema::create('client_closing_agent', function (Blueprint $table) {
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('closing_agent_id');

            $table->primary(['client_id', 'closing_agent_id']);

            $table->foreign('client_id')
                  ->references('id')->on('clients')
                  ->onDelete('cascade');

            $table->foreign('closing_agent_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_closing_agent');
    }
};

