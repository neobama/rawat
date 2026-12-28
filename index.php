<?php

require_once __DIR__ . '/kendali/AuthController.php';
require_once __DIR__ . '/layanan/AssetService.php';

if (!file_exists(BERKAS_BASIS_DATA)) {
    header('Location: ' . tautan('pasang.php'));
    exit;
}

$kendali = new AuthController();
$tampilan = $kendali->beranda();
$pengguna = $tampilan['pengguna'];

if ($pengguna !== null && $pengguna->berperan(Peran::PENGELOLA)) {
    header('Location: ' . tautan('pengelola/index.php'));
    exit;
}

$daftar_aset = (new AssetService())->semua();

$judul_halaman = 'Beranda';
require __DIR__ . '/inc/kepala.php';

?>

<h1>Laporkan kerusakan fasilitas</h1>
<p class="penjelas">
    Scan penanda QR yang tertempel pada fasilitas yang rusak. Identitas dan lokasi aset akan terisi
    otomatis, sehingga Anda cukup menjelaskan kerusakannya.
</p>

<div class="panel">
    <h2>Lacak laporan</h2>
    <form method="get" action="<?= tautan('tiket.php') ?>">
        <div class="ruas">
            <label for="nomor">Nomor tiket</label>
            <input type="search" id="nomor" name="nomor" placeholder="RWT-<?= date('Y') ?>-0001" required>
            <p class="petunjuk">Nomor tiket diberikan setelah laporan Anda terkirim.</p>
        </div>
        <button type="submit">Lihat status</button>
    </form>
</div>

<div class="panel">
    <h2>Simulasi pemindaian penanda QR</h2>
    <p class="petunjuk">
        Daftar ini disediakan agar alur pelaporan dapat diuji dari browser.
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode aset</th>
                <th>Nama aset</th>
                <th>Lokasi</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_aset as $aset) { ?>
                <?php if ($aset->aktif()) { ?>
                    <tr>
                        <td><?= aman($aset->kode()) ?></td>
                        <td><?= aman($aset->nama()) ?></td>
                        <td><?= aman($aset->lokasiLengkap()) ?></td>
                        <td>
                            <a class="tombol tombol-garis tombol-kecil"
                               href="<?= tautan('lapor.php') ?>?token=<?= urlencode($aset->tokenQR()) ?>">Scan</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/inc/kaki.php'; ?>
