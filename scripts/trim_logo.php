<?php
// Script temporaire : rogne les marges transparentes du logo PNG.
$src = __DIR__ . '/../public/images/zelabs-logo.png';
$dst = __DIR__ . '/../public/images/zelabs-logo.png';

$img = imagecreatefrompng($src);
$w = imagesx($img);
$h = imagesy($img);

$minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
$found = false;

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgba = imagecolorat($img, $x, $y);
        $alpha = ($rgba & 0x7F000000) >> 24; // 0 opaque .. 127 transparent
        if ($alpha < 110) { // pixel suffisamment visible
            $found = true;
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}

if (!$found) {
    fwrite(STDERR, "Aucun pixel opaque trouve\n");
    exit(1);
}

$pad = 6; // petite marge
$minX = max(0, $minX - $pad);
$minY = max(0, $minY - $pad);
$maxX = min($w - 1, $maxX + $pad);
$maxY = min($h - 1, $maxY + $pad);

$cw = $maxX - $minX + 1;
$ch = $maxY - $minY + 1;

$out = imagecreatetruecolor($cw, $ch);
imagealphablending($out, false);
imagesavealpha($out, true);
$transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefilledrectangle($out, 0, 0, $cw, $ch, $transparent);
imagecopy($out, $img, 0, 0, $minX, $minY, $cw, $ch);
imagepng($out, $dst);

echo "Origine: {$w}x{$h} -> Rogne: {$cw}x{$ch} (bbox {$minX},{$minY} {$maxX},{$maxY})\n";
