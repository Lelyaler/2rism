<?php
/**
 * Converts downloaded HD travel JPEGs into crisp 1280px-wide WebP (quality 86)
 * replacing tiny Figma export thumbnails across the 2rism theme.
 */
declare(strict_types=1);

$base = '/var/www/html/assets/templates/2rism/image';
$rawDir = $base . '/hd_raw';

$map = [
    'big-sur.jpg'        => $base . '/popular/img.webp',
    'prescott.jpg'       => $base . '/popular/img-1.webp',
    'fort-myers.jpg'     => $base . '/popular/img-2.webp',
    'tucson.jpg'         => $base . '/popular/img-3.webp',
    'st-joseph.jpg'      => $base . '/popular/img-4.webp',
    'madrid.jpg'         => $base . '/popular/img-5.webp',
    'amalfi.jpg'         => $base . '/popular/amalfi-coast.webp',
    'monastero.jpg'      => $base . '/hotels/Monastero.webp',
    'tremezzo.jpg'       => $base . '/hotels/Grand Hotel.webp',
    'udaipur.jpg'        => $base . '/hotels/Udaipur, India.webp',
    'beverly-hills.jpg'  => $base . '/hotels/AKA Beverly Hills.webp',
    'post-ranch.jpg'     => $base . '/hotels/post-ranch-inn.webp',
    'palacio-madrid.jpg' => $base . '/hotels/palacio-de-los-duques.webp',
    'sailing.jpg'        => $base . '/activities/Sailing.webp',
    'climbing.jpg'       => $base . '/activities/Climbing.webp',
    'skiing.jpg'         => $base . '/activities/Skiing.webp',
    'hiking.jpg'         => $base . '/activities/Hiking.webp',
    'about-lake.jpg'     => $base . '/about/about.webp',
];

$convert = static function (string $srcPath, string $dstPath, int $maxWidth = 1280): void {
    if (!is_file($srcPath)) {
        return;
    }
    $info = @getimagesize($srcPath);
    if (!$info) {
        echo "SKIP invalid image: {$srcPath}\n";
        return;
    }
    [$w, $h, $type] = $info;
    $img = match ($type) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($srcPath),
        IMAGETYPE_PNG  => @imagecreatefrompng($srcPath),
        IMAGETYPE_WEBP => @imagecreatefromwebp($srcPath),
        default        => false,
    };
    if (!$img) {
        echo "SKIP decode failed: {$srcPath}\n";
        return;
    }

    if ($w > $maxWidth) {
        $newW = $maxWidth;
        $newH = (int) round($h * ($maxWidth / $w));
        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagedestroy($img);
        $img = $dst;
        $w = $newW;
        $h = $newH;
    }

    @mkdir(dirname($dstPath), 0775, true);
    imagewebp($img, $dstPath, 86);
    imagedestroy($img);
    $kb = (int) round(filesize($dstPath) / 1024);
    echo sprintf("WEBP %-42s -> %4dx%-4d (%3d KB)\n", basename($dstPath), $w, $h, $kb);
};

foreach ($map as $rawName => $target) {
    $convert($rawDir . '/' . $rawName, $target, 1280);
}

// Also upgrade travel story WebPs from their higher-res JPG originals
$convert($base . '/travel/Brooklyn Bridge.jpg', $base . '/travel/Brooklyn Bridge.webp', 1000);
$convert($base . '/travel/East Village.jpg', $base . '/travel/East Village.webp', 880);
