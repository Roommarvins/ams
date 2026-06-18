<?php
/**
 * Generate a professional HTU logo placeholder (public/images/htu-logo.png)
 * Run: C:\xampp\php\php.exe scripts/generate-htu-logo.php
 */

$output = __DIR__ . '/../public/images/htu-logo.png';

if (! extension_loaded('gd')) {
    fwrite(STDERR, "GD extension required.\n");
    exit(1);
}

$width = 320;
$height = 320;
$img = imagecreatetruecolor($width, $height);
imagesavealpha($img, true);
imagealphablending($img, false);
$transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
imagefill($img, 0, 0, $transparent);
imagealphablending($img, true);

$green = imagecolorallocate($img, 13, 107, 82);
$greenDark = imagecolorallocate($img, 9, 71, 54);
$gold = imagecolorallocate($img, 201, 162, 39);
$white = imagecolorallocate($img, 255, 255, 255);

// Shield background
$cx = (int) ($width / 2);
$shield = [
    $cx, 24,
    $width - 36, 72,
    $width - 36, 196,
    $cx, $height - 24,
    36, 196,
    36, 72,
];
imagefilledpolygon($img, $shield, $green);
imagepolygon($img, $shield, $gold);

// Inner circle
imagefilledellipse($img, $cx, 148, 120, 120, $greenDark);
imageellipse($img, $cx, 148, 120, 120, $gold);

// HTU text
$font = 'C:/Windows/Fonts/arialbd.ttf';
if (! file_exists($font)) {
    $font = 'C:/Windows/Fonts/segoeuib.ttf';
}
if (file_exists($font)) {
    imagettftext($img, 36, 0, $cx - 52, 162, $white, $font, 'HTU');
} else {
    imagestring($img, 5, $cx - 24, 130, 'HTU', $white);
}

if (! is_dir(dirname($output))) {
    mkdir(dirname($output), 0755, true);
}

imagepng($img, $output);
imagedestroy($img);

echo "Created: {$output}\n";
