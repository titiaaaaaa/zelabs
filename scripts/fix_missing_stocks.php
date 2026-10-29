<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Stock;

$productsWithoutStock = Product::doesntHave('stock')->get();
$count = 0;

foreach ($productsWithoutStock as $product) {
    Stock::create([
        'product_id'      => $product->id,
        'quantity'        => 0,
        'alert_threshold' => 5,
    ]);
    $count++;
}

echo "Succès : {$count} fiche(s) de stock manquante(s) créée(s).\n";
