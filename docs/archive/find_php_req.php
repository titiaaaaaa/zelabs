<?php

$vendorDir = __DIR__ . '/vendor';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($vendorDir));

foreach ($it as $file) {
    if ($file->getFilename() === 'composer.json') {
        $path = $file->getPathname();
        $json = json_decode(file_get_contents($path), true);
        if (isset($json['require']['php'])) {
            $phpReq = $json['require']['php'];
            if (strpos($phpReq, '8.4') !== false || strpos($phpReq, '8.5') !== false) {
                echo "Package: " . ($json['name'] ?? 'unknown') . "\n";
                echo "Path: $path\n";
                echo "PHP Req: $phpReq\n\n";
            }
        }
    }
}
