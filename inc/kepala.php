<?php

require_once __DIR__ . '/fungsi.php';
require_once __DIR__ . '/../layanan/AuthService.php';

$pengguna = (new AuthService())->penggunaAktif();
$judul_halaman = $judul_halaman ?? 'Rawat';

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= aman($judul_halaman) ?> &middot; Rawat</title>
<link rel="stylesheet" href="<?= tautan('aset/gaya.css') ?>">
</head>
<body>

<header class="bilah">
    <div class="bilah-isi">
        <a class="merek" href="<?= tautan('index.php') ?>">
            Rawat
            <span>Pelaporan kerusakan fasilitas kampus</span>
        </a>

        <nav class="menu">
            <?php if ($pengguna === null) { ?>
                <a href="<?= tautan('masuk.php') ?>">Masuk</a>
            <?php } else { ?>
                <?php if ($pengguna->berperan(Peran::PENGELOLA)) { ?>
                    <a href="<?= tautan('pengelola/index.php') ?>">Dashboard</a>
                    <a href="<?= tautan('pengelola/aset.php') ?>">Data Aset</a>
                <?php } else { ?>
                    <a href="<?= tautan('laporan-saya.php') ?>">Laporan Saya</a>
                <?php } ?>
                <span class="nama-pengguna"><?= aman($pengguna->nama()) ?></span>
                <a class="keluar" href="<?= tautan('keluar.php') ?>">Keluar</a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="wadah">
