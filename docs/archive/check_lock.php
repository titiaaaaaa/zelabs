<?php

$lock = json_decode(file_get_contents('composer.lock'), true);
foreach ($lock['packages'] as $p) {
    if ($p['name'] === 'symfony/console') {
        echo "Locked Version: " . $p['version'] . "\n";
        echo "PHP Requirement: " . ($p['require']['php'] ?? 'none') . "\n";
    }
}
