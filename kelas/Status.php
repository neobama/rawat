<?php

class Status
{
    const DITERIMA = 'Diterima';
    const DIVERIFIKASI = 'Diverifikasi';
    const DALAM_PENGERJAAN = 'Dalam Pengerjaan';
    const SELESAI = 'Selesai';
    const DITOLAK = 'Ditolak';

    const ALUR = [
        self::DITERIMA => [self::DIVERIFIKASI, self::DITOLAK],
        self::DIVERIFIKASI => [self::DALAM_PENGERJAAN, self::DITOLAK],
        self::DALAM_PENGERJAAN => [self::SELESAI],
        self::SELESAI => [],
        self::DITOLAK => [],
    ];

    public static function lanjutanDari($status)
    {
        return self::ALUR[$status] ?? [];
    }

    public static function akhir($status)
    {
        return $status === self::SELESAI || $status === self::DITOLAK;
    }

    public static function warna($status)
    {
        $peta = [
            self::DITERIMA => 'biru',
            self::DIVERIFIKASI => 'ungu',
            self::DALAM_PENGERJAAN => 'kuning',
            self::SELESAI => 'hijau',
            self::DITOLAK => 'merah',
        ];

        return $peta[$status] ?? 'biru';
    }
}
