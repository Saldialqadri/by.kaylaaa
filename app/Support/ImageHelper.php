<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImageHelper
{
    public static function toDataUri(UploadedFile $file, int $maxWidth = 900, int $quality = 78): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $raw = file_get_contents($file->getRealPath());

        if ($raw === false) {
            return '';
        }

        if (! function_exists('imagecreatefromstring')) {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        $src = @imagecreatefromstring($raw);
        if ($src === false) {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        if ($origW > $maxWidth && $origW > 0) {
            $newW = $maxWidth;
            $newH = (int) round(($origH / $origW) * $newW);
            $dst = imagecreatetruecolor($newW, $newH);

            if ($mime === 'image/png' || $mime === 'image/webp') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
                imagefill($dst, 0, 0, $transparent);
            }

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($src);
            $src = $dst;
        }

        ob_start();
        if ($mime === 'image/png') {
            imagepng($src, null, 7);
            $outMime = 'image/png';
        } else {
            imagejpeg($src, null, $quality);
            $outMime = 'image/jpeg';
        }
        $compressed = ob_get_clean();
        imagedestroy($src);

        if ($compressed === false || $compressed === '') {
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        return 'data:' . $outMime . ';base64,' . base64_encode($compressed);
    }
}
