<?php
declare(strict_types=1);

/**
 * One-shot image optimizer for Tranquil Bay Seafoods assets.
 * Overwrites originals with resized/compressed versions (keeps same filenames).
 */

$root = dirname(__DIR__) . '/assets/images';

$jobs = [
    // path relative to assets/images, max width, jpeg quality
    ['hero-ocean.jpg', 1600, 72],
    ['about-ice.jpg', 1200, 72],
    ['product-tuna.jpg', 1200, 72],
    ['product-swordfish.jpg', 1200, 72],
    ['page-banner-locations.jpg', 1400, 72],
    ['page-banner-quality.jpg', 1400, 72],
    ['page-banner-contact.jpg', 1400, 72],
    ['page-banner-products.jpg', 1400, 72],
    ['page-banner-about.jpg', 1400, 72],
    ['logo.jpg', 512, 82],
];

function optimize_jpeg(string $path, int $maxWidth, int $quality): array
{
    if (!is_file($path)) {
        return ['ok' => false, 'msg' => 'missing'];
    }

    $before = filesize($path) ?: 0;
    $info = @getimagesize($path);
    if ($info === false || ($info[2] ?? 0) !== IMAGETYPE_JPEG) {
        return ['ok' => false, 'msg' => 'not jpeg'];
    }

    $src = @imagecreatefromjpeg($path);
    if (!$src) {
        return ['ok' => false, 'msg' => 'read failed'];
    }

    $w = imagesx($src);
    $h = imagesy($src);
    $newW = $w;
    $newH = $h;

    if ($w > $maxWidth) {
        $newW = $maxWidth;
        $newH = (int) round($h * ($maxWidth / $w));
    }

    if ($newW !== $w || $newH !== $h) {
        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagedestroy($src);
        $src = $dst;
    }

    // Re-encode in place
    $tmp = $path . '.tmp.jpg';
    if (!imagejpeg($src, $tmp, $quality)) {
        imagedestroy($src);
        return ['ok' => false, 'msg' => 'encode failed'];
    }
    imagedestroy($src);

    if (!rename($tmp, $path)) {
        @unlink($tmp);
        return ['ok' => false, 'msg' => 'replace failed'];
    }

    $after = filesize($path) ?: 0;
    return [
        'ok' => true,
        'before' => $before,
        'after' => $after,
        'dims' => "{$newW}x{$newH}",
    ];
}

// Small logo for UI chrome
function make_logo_sm(string $srcPath, string $destPath): array
{
    if (!is_file($srcPath)) {
        return ['ok' => false, 'msg' => 'missing logo'];
    }
    $src = @imagecreatefromjpeg($srcPath);
    if (!$src) {
        return ['ok' => false, 'msg' => 'read failed'];
    }
    $size = 216;
    $dst = imagecreatetruecolor($size, $size);
    $w = imagesx($src);
    $h = imagesy($src);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $size, $size, $w, $h);
    imagedestroy($src);
    $ok = imagejpeg($dst, $destPath, 82);
    imagedestroy($dst);
    return ['ok' => (bool) $ok, 'after' => is_file($destPath) ? filesize($destPath) : 0];
}

echo "Optimizing images in {$root}\n";
foreach ($jobs as [$file, $maxW, $q]) {
    $path = $root . '/' . $file;
    $result = optimize_jpeg($path, $maxW, $q);
    if (!$result['ok']) {
        echo "SKIP {$file}: {$result['msg']}\n";
        continue;
    }
    $saved = $result['before'] - $result['after'];
    printf(
        "OK %-28s %6.0f KB -> %6.0f KB  (-%0.0f KB)  %s\n",
        $file,
        $result['before'] / 1024,
        $result['after'] / 1024,
        $saved / 1024,
        $result['dims']
    );
}

$logoSm = make_logo_sm($root . '/logo.jpg', $root . '/logo-sm.jpg');
if ($logoSm['ok']) {
    printf("OK logo-sm.jpg created (%0.0f KB)\n", ($logoSm['after'] ?? 0) / 1024);
} else {
    echo "FAIL logo-sm.jpg: {$logoSm['msg']}\n";
}

echo "Done.\n";
