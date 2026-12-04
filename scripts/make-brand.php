<?php

// One-off: builds web-sized brand assets from the original 8609px logo PNG.
[$_, $src, $out, $photo] = $argv;
$im = imagecreatefrompng($src);
$w = imagesx($im);
$h = imagesy($im);
$nw = 640;
$nh = (int) round($h * $nw / $w);
$small = imagecreatetruecolor($nw, $nh);
imagealphablending($small, false);
imagesavealpha($small, true);
imagecopyresampled($small, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
imagewebp($small, "$out/logo.webp", 90);
imagepng($small, "$out/logo.png", 9);
// Dark-mode variant: near-black pixels → near-white, keep blue & silver.
$dark = imagecreatetruecolor($nw, $nh);
imagealphablending($dark, false);
imagesavealpha($dark, true);
for ($y = 0; $y < $nh; $y++) {
    for ($x = 0; $x < $nw; $x++) {
        $c = imagecolorat($small, $x, $y);
        $a = ($c >> 24) & 0x7F;
        $r = ($c >> 16) & 255;
        $g = ($c >> 8) & 255;
        $b = $c & 255;
        if (max($r, $g, $b) < 70) {
            $r = $g = $b = 245;
        } elseif ($b > 140 && $r < 110) {
            $r = 120;
            $g = 145;
            $b = 230;
        }
        imagesetpixel($dark, $x, $y, imagecolorallocatealpha($dark, $r, $g, $b, $a));
    }
}
imagewebp($dark, "$out/logo-dark.webp", 90);
// Square icon: crop the "SS" mark.
foreach ([192, 512, 64] as $s) {
    $ic = imagecreatetruecolor($s, $s);
    imagefill($ic, 0, 0, imagecolorallocate($ic, 255, 255, 255));
    $cw = (int) ($w * 0.36);
    $ch = (int) ($h * 0.6);
    $sc = min($s * 0.84 / $cw, $s * 0.84 / $ch);
    imagecopyresampled($ic, $im, (int) (($s - $cw * $sc) / 2), (int) (($s - $ch * $sc) / 2), 0, 0, (int) ($cw * $sc), (int) ($ch * $sc), $cw, $ch);
    imagepng($ic, $s === 64 ? dirname($out).'/favicon.png' : "$out/icon-$s.png");
}
// Default OG image 1200x630 from a project photo.
$p = imagecreatefromstring(file_get_contents($photo));
$og = imagecreatetruecolor(1200, 630);
$pw = imagesx($p);
$ph = imagesy($p);
$r = max(1200 / $pw, 630 / $ph);
$cw = (int) (1200 / $r);
$ch = (int) (630 / $r);
imagecopyresampled($og, $p, 0, 0, (int) (($pw - $cw) / 2), (int) (($ph - $ch) / 2), 1200, 630, $cw, $ch);
imagejpeg($og, "$out/og-default.jpg", 82);
echo "done\n";
