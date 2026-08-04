<?php
// Script temporaire : extrait l'icône (globe + chapeau) du logo rogné.
$src = __DIR__ . '/../public/images/zelabs-logo.png';
$dst = __DIR__ . '/../public/images/zelabs-icon.png';

$img = imagecreatefrompng($src);
$h = imagesy($img);

// L'icône occupe la partie gauche du lockup rogné (350x118).
$cropW = 126;
$cropH = $h;

$out = imagecreatetruecolor($cropW, $cropH);
imagealphablending($out, false);
imagesavealpha($out, true);
$transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefilledrectangle($out, 0, 0, $cropW, $cropH, $transparent);
imagecopy($out, $img, 0, 0, 0, 0, $cropW, $cropH);
imagepng($out, $dst);

echo "Icone: {$cropW}x{$cropH}\n";
