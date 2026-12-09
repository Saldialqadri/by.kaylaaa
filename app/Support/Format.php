<?php

namespace App\Support;

class Format
{
    public static function rupiah(int|float|null $amount): string
    {
        $value = (int) round((float) ($amount ?? 0));

        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    public static function tanggal(?\DateTimeInterface $date): string
    {
        if ($date === null) {
            return '-';
        }

        return \Carbon\Carbon::instance($date)->timezone('Asia/Makassar')->format('d M Y, H:i') . ' WITA';
    }

    public static function imageUrl(?string $path, string $fallback = 'images/banners/katalog-buket.png'): string
    {
        if ($path === null || $path === '') {
            return asset($fallback);
        }

        if (str_starts_with($path, 'data:image/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset($path);
    }
}
