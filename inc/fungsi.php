<?php

require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/../kelas/Status.php';

function akar_aplikasi()
{
    $jalur = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $jalur = rtrim($jalur, '/');

    if (substr($jalur, -10) === '/pengelola') {
        $jalur = substr($jalur, 0, -10);
    }

    return $jalur;
}

function tautan($berkas)
{
    return akar_aplikasi() . '/' . ltrim($berkas, '/');
}

function alamat_penuh($berkas)
{
    $aman = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $skema = $aman ? 'https' : 'http';
    $inang = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

    return $skema . '://' . $inang . tautan($berkas);
}

function aman($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function format_waktu($waktu)
{
    if (empty($waktu)) {
        return '-';
    }

    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $cap = strtotime($waktu);

    return date('j', $cap) . ' ' . $bulan[(int) date('n', $cap) - 1] . ' ' . date('Y, H:i', $cap);
}

function warna_status($status)
{
    return Status::warna($status);
}

function waktu_sekarang()
{
    return date('Y-m-d H:i:s');
}
