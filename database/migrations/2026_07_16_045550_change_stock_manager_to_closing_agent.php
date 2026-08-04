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
        DB::table('users')->where('role', 'stock_manager')->update(['role' => 'closing_agent']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reversal is not straightforward unless we kept track of who was previously a stock manager.
        // We will leave this empty as we don't plan to revert this structural change.
    }
};
