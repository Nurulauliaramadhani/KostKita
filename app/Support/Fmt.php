<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Helper format tampilan (rupiah, periode, tanggal, label status).
 */
class Fmt
{
    private const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function rp($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }

    /** Contoh: 18000000 => "Rp 18 jt" */
    public static function rpShort($n): string
    {
        if ($n >= 1000000) {
            $v = number_format(round($n / 1000000, 1), 1, ',', '.');
            return 'Rp ' . rtrim(rtrim($v, '0'), ',') . ' jt';
        }
        return self::rp($n);
    }

    public static function periode(?CarbonInterface $d): string
    {
        return $d ? self::BULAN[$d->month] . ' ' . $d->year : '-';
    }

    public static function tanggal(?CarbonInterface $d, string $kosong = '-'): string
    {
        return $d ? $d->format('d/m/Y') : $kosong;
    }

    /** Kelas CSS untuk label status. */
    public static function badge(?string $status): string
    {
        return match ($status) {
            'Terisi' => 'b-blue',
            'Kosong', 'Lunas', 'Aktif' => 'b-green',
            'Booking', 'Belum Lunas' => 'b-amber',
            default => 'b-gray',
        };
    }
}
