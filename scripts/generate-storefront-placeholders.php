<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$base = $root.'/public/images/storefront';

$dirs = [
    $base.'/hero',
    $base.'/categories',
    $base.'/products',
    $base.'/banner',
    $base.'/lookbook',
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

/** @return array{0:int,1:int,2:int} */
function rgb(string $hex): array
{
    $hex = ltrim($hex, '#');

    return [
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2)),
    ];
}

function save_webp(\GdImage $img, string $path, int $quality = 84): void
{
    imagewebp($img, $path, $quality);
    imagedestroy($img);
}

function gradient_canvas(int $w, int $h, string $top, string $bottom): \GdImage
{
    $img = imagecreatetruecolor($w, $h);
    imagealphablending($img, true);

    [$r1, $g1, $b1] = rgb($top);
    [$r2, $g2, $b2] = rgb($bottom);

    for ($y = 0; $y < $h; $y++) {
        $t = $h <= 1 ? 0 : $y / ($h - 1);
        $r = (int) round($r1 + ($r2 - $r1) * $t);
        $g = (int) round($g1 + ($g2 - $g1) * $t);
        $b = (int) round($b1 + ($b2 - $b1) * $t);
        $col = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $w, $y, $col);
    }

    return $img;
}

function sheen_overlay(\GdImage $img, int $w, int $h): void
{
    $white = imagecolorallocatealpha($img, 255, 255, 255, 105);
    imagefilledellipse($img, (int) ($w * 0.72), (int) ($h * 0.18), (int) ($w * 0.55), (int) ($h * 0.35), $white);
}

function draw_nails(\GdImage $img, int $w, int $h, string $fill, int $count = 5): void
{
    [$fr, $fg, $fb] = rgb($fill);
    $nail = imagecolorallocate($img, $fr, $fg, $fb);
    $stroke = imagecolorallocatealpha($img, 53, 43, 51, 40);

    $baseY = (int) ($h * 0.68);
    $spacing = $w / ($count + 1);
    $rots = [-14, -7, 0, 7, 14];

    for ($i = 0; $i < $count; $i++) {
        $cx = (int) ($spacing * ($i + 1));
        $nw = (int) ($w * 0.09);
        $nh = (int) ($h * 0.22);
        $rot = $rots[$i] ?? 0;

        $poly = [];
        for ($a = 0; $a < 360; $a += 18) {
            $rad = deg2rad($a + $rot);
            $rx = $nw * (0.55 + 0.45 * cos($rad));
            $ry = $nh * (0.55 + 0.45 * sin($rad));
            $poly[] = (int) ($cx + $rx * cos($rad * 1.12));
            $poly[] = (int) ($baseY + $ry * sin($rad * 0.9) - $nh * 0.55);
        }

        imagefilledpolygon($img, $poly, $nail);
        imagepolygon($img, $poly, $stroke);
    }
}

function product_card(int $w, int $h, string $title, array $bg, string $nailFill, string $accent): \GdImage
{
    $img = gradient_canvas($w, $h, $bg[0], $bg[1]);
    sheen_overlay($img, $w, $h);
    draw_nails($img, $w, $h, $nailFill);

    [$ar, $ag, $ab] = rgb($accent);
    $accentCol = imagecolorallocatealpha($img, $ar, $ag, $ab, 60);
    imagefilledellipse($img, (int) ($w / 2), (int) ($h * 0.9), (int) ($w * 0.55), (int) ($h * 0.05), $accentCol);

    $textCol = imagecolorallocate($img, 53, 43, 51);
    $font = 5;
    $tw = imagefontwidth($font) * strlen($title);
    imagestring($img, $font, (int) (($w - $tw) / 2), (int) ($h * 0.82), $title, $textCol);

    return $img;
}

$products = [
    ['rose-milk-nude', 'Rose Milk Nude', ['#fff5f3', '#f3d4d8'], '#e8b4bc', '#c95a72'],
    ['latte-cream', 'Latte Cream', ['#faf6f0', '#e8ddd0'], '#d4c4b0', '#a8927a'],
    ['champagne-sparkle', 'Champagne Sparkle', ['#fff9ee', '#f5e6c8'], '#e8d4a8', '#c9a227'],
    ['classic-french-almond', 'Classic French', ['#fff8f5', '#f7ecef'], '#fce8e4', '#3b2f38'],
    ['cherry-gloss-red', 'Cherry Gloss Red', ['#fff0f0', '#ffd6d6'], '#c41e3a', '#8b1538'],
    ['pearl-bridal', 'Pearl Bridal', ['#fffcfa', '#f5f0ea'], '#f0ebe3', '#d4c8bc'],
    ['midnight-chrome', 'Midnight Chrome', ['#e8ecf5', '#c9d4ea'], '#6a8fc9', '#4a5f8c'],
    ['lavender-haze', 'Lavender Haze', ['#f5f0fa', '#e4d4f4'], '#c4a8e0', '#9b7ec8'],
];

$gallerySecond = ['rose-milk-nude', 'champagne-sparkle', 'classic-french-almond', 'pearl-bridal'];

foreach ($products as [$slug, $title, $bg, $fill, $acc]) {
    save_webp(product_card(800, 1000, $title, $bg, $fill, $acc), $base.'/products/'.$slug.'-1.webp');
    if (in_array($slug, $gallerySecond, true)) {
        $alt = product_card(800, 1000, $title.' · angle', [$bg[1], $bg[0]], $fill, $acc);
        save_webp($alt, $base.'/products/'.$slug.'-2.webp');
    }
}

$categories = [
    ['nude-natural', 'Nude & Natural', ['#faf6f2', '#f0e0e4'], '#e8b4bc'],
    ['glitter-glam', 'Glitter & Glam', ['#fff9ee', '#f3e2c6'], '#e8d4a8'],
    ['french-tips', 'French Tips', ['#fffaf8', '#f3ebe8'], '#fce8e4'],
    ['bold-art', 'Bold Art', ['#fff0f2', '#ffd9df'], '#c41e3a'],
    ['bridal-special', 'Bridal & Special', ['#fffcfa', '#f0ebe5'], '#d4c8bc'],
];

foreach ($categories as [$slug, $title, $bg, $fill]) {
    $img = product_card(600, 600, $title, $bg, $fill, '#e26884');
    save_webp($img, $base.'/categories/'.$slug.'.webp');
}

$hero = gradient_canvas(1600, 900, '#faf6f2', '#ece6f3');
sheen_overlay($hero, 1600, 900);
draw_nails($hero, 1600, 900, '#e8b4bc', 5);
$heroText = imagecolorallocate($hero, 53, 43, 51);
imagestring($hero, 5, 72, 780, 'Gloss Nails Studio · Press-on handmade', $heroText);
save_webp($hero, $base.'/hero/hero-main.webp');

$banner = gradient_canvas(1600, 520, '#f6e8ec', '#faf3e7');
sheen_overlay($banner, 1600, 520);
$bannerText = imagecolorallocate($banner, 53, 43, 51);
imagestring($banner, 5, 80, 420, 'Set press-on lengkap · Ukuran XS-L dalam mm', $bannerText);
save_webp($banner, $base.'/banner/promo-banner.webp');

$lookbookProducts = ['rose-milk-nude', 'champagne-sparkle', 'classic-french-almond', 'cherry-gloss-red'];
foreach ($lookbookProducts as $i => $slug) {
    $meta = null;
    foreach ($products as $row) {
        if ($row[0] === $slug) {
            $meta = $row;
            break;
        }
    }
    if ($meta === null) {
        continue;
    }
    [, $title, $bg, $fill, $acc] = $meta;
    save_webp(product_card(800, 1000, $title, $bg, $fill, $acc), $base.'/lookbook/lookbook-'.($i + 1).'.webp');
}

$readme = <<<MD
# Storefront placeholder images

| File | Slot | Dimensions |
| --- | --- | --- |
| hero/hero-main.webp | Hero background | 1600×900 |
| banner/promo-banner.webp | Promo band | 1600×520 |
| categories/{slug}.webp | Category card | 600×600 (1:1) |
| products/{slug}-1.webp | Product primary | 800×1000 (4:5) |
| products/{slug}-2.webp | Product gallery alt | 800×1000 (4:5) |
| lookbook/lookbook-1.webp … lookbook-4.webp | Real nails row | 800×1000 (4:5) |

Regenerate: `php scripts/generate-storefront-placeholders.php`
MD;

file_put_contents($base.'/README.md', $readme);

echo "Storefront WebP placeholders generated in public/images/storefront/\n";
