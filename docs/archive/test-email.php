<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Mail;

echo "Test d'envoi d'email...\n\n";

// Récupérer les admins
$admins = User::where('role', User::ROLE_ADMIN)->get();

echo "Nombre d'admins trouvés : " . $admins->count() . "\n";

foreach ($admins as $admin) {
    echo "Admin : {$admin->name} ({$admin->email})\n";
    
    try {
        Mail::send('emails.client-association-request', [
            'userName' => 'Test User',
            'userEmail' => 'test@example.com',
            'userPhone' => '+225 00 00 00 00 00',
            'neighborhood' => 'Cocody Test',
            'userId' => 999,
        ], function ($message) use ($admin) {
            $message->to($admin->email)
                    ->subject('TEST - Nouvelle demande d\'association client - ZLMS');
        });
        
        echo "✓ Email envoyé avec succès à {$admin->email}\n";
    } catch (\Exception $e) {
        echo "✗ Erreur : " . $e->getMessage() . "\n";
    }
}

echo "\nVérifiez le fichier storage/logs/laravel.log pour voir l'email.\n";
