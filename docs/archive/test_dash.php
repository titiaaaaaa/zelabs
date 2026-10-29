<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "Testing Admin User Dashboard:\n";
$admin = User::withRole(User::ROLE_ADMIN)->first() ?? User::factory()->make(['role' => User::ROLE_ADMIN]);
auth()->login($admin);
$c = Livewire::test(\App\Livewire\Dashboard::class);
echo "Admin Dashboard rendered OK!\n";

echo "Testing Client User Dashboard:\n";
$client = User::withRole(User::ROLE_CLIENT)->first() ?? User::factory()->make(['role' => User::ROLE_CLIENT]);
auth()->login($client);
$c2 = Livewire::test(\App\Livewire\Dashboard::class);
echo "Client Dashboard rendered OK!\n";

echo "Testing Staff User Dashboard:\n";
$staff = User::withRole(User::ROLE_CLOSING_AGENT)->first() ?? User::factory()->make(['role' => User::ROLE_CLOSING_AGENT]);
auth()->login($staff);
$c3 = Livewire::test(\App\Livewire\Dashboard::class);
echo "Staff Dashboard rendered OK!\n";

echo "ALL DASHBOARD TESTS PASSED!\n";
