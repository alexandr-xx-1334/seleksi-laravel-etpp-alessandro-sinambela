<?php

namespace App\Support;

class Format
{
    public const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    /** 5000000 -> "Rp5.000.000" */
    public static function rupiah(int $nilai): string
    {
        return 'Rp'.number_format($nilai, 0, ',', '.');
    }

    /** "87.50" -> "87,5%" */
    public static function persen(string|float $nilai): string
    {
        return rtrim(rtrim(number_format((float) $nilai, 2, ',', '.'), '0'), ',').'%';
    }

    public static function periode(int $bulan, int $tahun): string
    {
        return self::BULAN[$bulan].' '.$tahun;
    }
}
