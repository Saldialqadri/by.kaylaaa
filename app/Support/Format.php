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

        return $date->format('d M Y, H:i');
    }
}
