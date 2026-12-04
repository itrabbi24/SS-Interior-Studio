<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores uploaded images on the public disk, resized (max edge) and re-encoded to WebP via GD
 * so client-uploaded phone photos stay fast on mobile.
 */
class Media
{
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        // Root-relative so images work on any host/domain (localhost, staging, production) without APP_URL coupling.
        return '/storage/'.ltrim($path, '/');
    }

    /** @return array{path:string,width:int|null,height:int|null} */
    public static function store(UploadedFile $file, string $dir, int $maxEdge = 2000): array
    {
        return self::storeBinary(file_get_contents($file->getRealPath()), $dir, $maxEdge, $file->getClientOriginalExtension());
    }

    /** @return array{path:string,width:int|null,height:int|null} */
    public static function storeBinary(string $binary, string $dir, int $maxEdge = 2000, string $fallbackExt = 'jpg'): array
    {
        $name = $dir.'/'.now()->format('Y/m').'/'.Str::random(24);
        $img = function_exists('imagecreatefromstring') ? @imagecreatefromstring($binary) : false;

        if ($img === false || ! function_exists('imagewebp')) {
            $path = $name.'.'.strtolower($fallbackExt ?: 'jpg');
            Storage::disk('public')->put($path, $binary);

            return ['path' => $path, 'width' => null, 'height' => null];
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $scale = min(1, $maxEdge / max($w, $h));
        if ($scale < 1) {
            $nw = (int) round($w * $scale);
            $nh = (int) round($h * $scale);
            $dst = imagecreatetruecolor($nw, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $dst;
            [$w, $h] = [$nw, $nh];
        }

        ob_start();
        imagewebp($img, null, 82);
        $data = ob_get_clean();
        imagedestroy($img);

        $path = $name.'.webp';
        Storage::disk('public')->put($path, $data);

        return ['path' => $path, 'width' => $w, 'height' => $h];
    }

    public static function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
