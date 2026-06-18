<?php
/**
 * Download official HTU campus photos and prepare public/images assets.
 * Run: php scripts/fetch-htu-images.php
 */

if (! extension_loaded('gd')) {
    fwrite(STDERR, "GD extension required.\n");
    exit(1);
}

$dir = __DIR__ . '/../public/images';
if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

function download(string $url, string $dest): bool
{
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 60,
            'header' => "User-Agent: AMS-HTU-Image-Fetch/1.0\r\n",
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $data = @file_get_contents($url, false, $ctx);
    if ($data === false || strlen($data) < 1000) {
        return false;
    }

    return file_put_contents($dest, $data) !== false;
}

function loadImage(string $path)
{
    $info = @getimagesize($path);
    if (! $info) {
        return null;
    }

    return match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
        IMAGETYPE_PNG => @imagecreatefrompng($path),
        IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
        default => null,
    };
}

function coverCrop($src, int $targetW, int $targetH)
{
    $srcW = imagesx($src);
    $srcH = imagesy($src);
    $scale = max($targetW / $srcW, $targetH / $srcH);
    $cropW = (int) round($targetW / $scale);
    $cropH = (int) round($targetH / $scale);
    $srcX = (int) max(0, ($srcW - $cropW) / 2);
    $srcY = (int) max(0, ($srcH - $cropH) / 2);

    $dst = imagecreatetruecolor($targetW, $targetH);
    imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);

    return $dst;
}

function saveLandscapePng(string $sourcePath, string $outputPath, int $w = 1920, int $h = 1080): bool
{
    $src = loadImage($sourcePath);
    if (! $src) {
        return false;
    }

    $dst = coverCrop($src, $w, $h);
    $ok = imagepng($dst, $outputPath, 6);
    imagedestroy($src);
    imagedestroy($dst);

    return $ok && filesize($outputPath) > 0;
}

function savePortraitPng(string $sourcePath, string $outputPath, int $w = 600, int $h = 750): bool
{
    $src = loadImage($sourcePath);
    if (! $src) {
        return false;
    }

    $dst = coverCrop($src, $w, $h);
    $ok = imagepng($dst, $outputPath, 6);
    imagedestroy($src);
    imagedestroy($dst);

    return $ok && filesize($outputPath) > 0;
}

function makeCampusPlaceholder(string $path, array $top, array $bottom): void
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

function makeAlumniPlaceholder(string $path): void
{
    $w = 600;
    $h = 750;
    $img = imagecreatetruecolor($w, $h);

    for ($y = 0; $y < $h; $y++) {
        $t = $y / $h;
        $r = (int) (20 * (1 - $t) + 9 * $t);
        $g = (int) (45 * (1 - $t) + 71 * $t);
        $b = (int) (80 * (1 - $t) + 54 * $t);
        $line = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $w, $y, $line);
    }

    $skin = imagecolorallocate($img, 198, 154, 118);
    $suit = imagecolorallocate($img, 25, 42, 86);
    $shirt = imagecolorallocate($img, 240, 240, 245);
    $hair = imagecolorallocate($img, 45, 35, 28);

    imagefilledellipse($img, (int) ($w / 2), 220, 140, 160, $skin);
    imagefilledellipse($img, (int) ($w / 2), 175, 150, 110, $hair);
    imagefilledrectangle($img, (int) ($w / 2 - 55), 290, (int) ($w / 2 + 55), 420, $skin);
    imagefilledrectangle($img, (int) ($w / 2 - 130), 400, (int) ($w / 2 + 130), $h, $suit);
    imagefilledrectangle($img, (int) ($w / 2 - 35), 400, (int) ($w / 2 + 35), 580, $shirt);
    imagefilledellipse($img, (int) ($w / 2), 520, 50, 70, $shirt);

    imagepng($img, $path, 6);
    imagedestroy($img);
}

$campusSources = [
    'htu-campus-1.png' => [
        'url' => 'https://htu.edu.gh/wp-content/uploads/2022/06/HEAD-PHOTOS-02-2048x978.jpg',
        'placeholder' => [[106, 103, 206], [30, 80, 50]],
    ],
    'htu-campus-2.png' => [
        'url' => 'https://htu.edu.gh/wp-content/uploads/2022/06/HEAD-PHOTOS-03-2048x978.jpg',
        'placeholder' => [[75, 70, 160], [25, 70, 45]],
    ],
];

$alumniCandidates = [
    'https://htu.edu.gh/wp-content/uploads/2026/06/IMG-20260602-WA0009-1500x1000.jpg',
    'https://htu.edu.gh/wp-content/uploads/2022/06/MG_0153.jpg',
    'https://htu.edu.gh/wp-content/uploads/2025/01/media-01.png',
];

$results = [];
$tmpdir = sys_get_temp_dir();

foreach ($campusSources as $filename => $meta) {
    $out = $dir . '/' . $filename;
    $tmp = $tmpdir . '/htu-' . md5($meta['url']) . '.dl';
    $type = 'placeholder (GD script)';

    if (download($meta['url'], $tmp) && saveLandscapePng($tmp, $out)) {
        $type = 'real (htu.edu.gh gallery)';
    } else {
        makeCampusPlaceholder($out, $meta['placeholder'][0], $meta['placeholder'][1]);
    }

    @unlink($tmp);
    $results[$filename] = ['type' => $type, 'bytes' => filesize($out)];
}

$alumniOut = $dir . '/htu-alumni-man.png';
$alumniType = 'placeholder (GD silhouette)';
$alumniOk = false;

foreach ($alumniCandidates as $url) {
    $tmp = $tmpdir . '/htu-alumni-' . md5($url) . '.dl';
    if (download($url, $tmp) && savePortraitPng($tmp, $alumniOut)) {
        $alumniType = 'derived from htu.edu.gh (' . basename(parse_url($url, PHP_URL_PATH)) . ')';
        $alumniOk = true;
        @unlink($tmp);
        break;
    }
    @unlink($tmp);
}

if (! $alumniOk) {
    makeAlumniPlaceholder($alumniOut);
}

$results['htu-alumni-man.png'] = [
    'type' => $alumniType,
    'bytes' => filesize($alumniOut),
];

echo "HTU image fetch complete:\n";
foreach ($results as $file => $meta) {
    $kb = round($meta['bytes'] / 1024, 1);
    $info = @getimagesize($dir . '/' . $file);
    $dims = $info ? "{$info[0]}x{$info[1]}" : 'unknown';
    $valid = ($meta['bytes'] > 0 && $info) ? "valid PNG {$dims}" : 'INVALID';
    echo "  {$file}: {$meta['type']} — {$kb} KB ({$valid})\n";
}
