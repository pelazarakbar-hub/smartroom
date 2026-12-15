<?php

namespace App\Support;

/**
 * Membaca ambang dari config/smartroom.php. Dibaca langsung dari berkas agar juga berfungsi
 * di tes unit tanpa aplikasi Laravel.
 */
class Thresholds
{
    private static ?array $values = null;

    public static function get(string $key): float|int
    {
        self::$values ??= require __DIR__.'/../../config/smartroom.php';

        return self::$values[$key];
    }

    /** Angka tanpa nol di belakang koma: 28.0 menjadi "28", 27.5 tetap "27.5". */
    public static function text(string $key): string
    {
        return rtrim(rtrim(number_format((float) self::get($key), 1, '.', ''), '0'), '.');
    }
}
