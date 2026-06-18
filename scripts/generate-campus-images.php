<?php

$dir = __DIR__ . '/../public/images';
if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

function makeCampus(string $path, array $top, array $bottom): void
{
    $width = 1920;
    $height = 1080;
    $image = imagecreatetruecolor($width, $height);

    for ($y = 0; $y < $height; $y++) {
        $t = $y / $height;
        $r = (int) ($top[0] * (1 - $t) + $bottom[0] * $t);
        $g = (int) ($top[1] * (1 - $t) + $bottom[1] * $t);
        $b = (int) ($top[2] * (1 - $t) + $bottom[2] * $t);
        $line = imagecolorallocate($image, $r, $g, $b);
        imageline($image, 0, $y, $width, $y, $line);
    }

    $building = imagecolorallocatealpha($image, 80, 75, 140, 60);
    imagefilledrectangle($image, 200, 400, 900, 700, $building);
    imagefilledrectangle($image, 1000, 350, 1700, 650, $building);

    $green = imagecolorallocatealpha($image, 60, 140, 80, 50);
    imagefilledellipse($image, 400, 850, 500, 300, $green);
    imagefilledellipse($image, 1400, 800, 600, 350, $green);

    imagepng($image, $path);
    imagedestroy($image);
}

makeCampus($dir . '/htu-campus-1.png', [106, 103, 206], [30, 80, 50]);
makeCampus($dir . '/htu-campus-2.png', [75, 70, 160], [25, 70, 45]);

echo "Created campus images in {$dir}\n";
