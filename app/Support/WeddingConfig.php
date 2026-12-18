<?php

namespace App\Support;

class WeddingConfig
{
    public const WHATSAPP_ADMIN = '6285178026366';
    public const WHATSAPP_DISPLAY = '+62 851-7802-6366';
    public const INSTAGRAM_HANDLE = 'lovelya_rias_pengantin';
    public const INSTAGRAM_URL = 'https://www.instagram.com/lovelya_rias_pengantin?knvt=MTFka2thYXk5dGt6NQ==';

    public static function whatsappUrl(string $message = ''): string
    {
        $base = 'https://wa.me/' . self::WHATSAPP_ADMIN;
        if ($message !== '') {
            return $base . '?text=' . rawurlencode($message);
        }
        return $base;
    }

    public static function rupiah(float|int|string $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    public static function tanggalIndo(string $dateStr): string
    {
        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $ts = strtotime($dateStr);
        if (!$ts) {
            return $dateStr;
        }
        return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}
