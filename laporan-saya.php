<?php

require_once __DIR__ . '/kendali/ReportController.php';

$kendali = new ReportController();
$tampilan = $kendali->laporanSaya();
$daftar = $tampilan['daftar'];

$judul_halaman = 'Laporan Saya';
require __DIR__ . '/inc/kepala.php';

?>

<h1>Laporan saya</h1>
<p class="penjelas">Seluruh laporan kerusakan yang Anda kirim beserta status penanganannya.</p>

<div class="panel">
    <?php if (count($daftar) === 0) { ?>
        <p>Belum ada laporan. Pindai penanda QR pada fasilitas yang rusak untuk membuat laporan pertama.</p>
        <a class="tombol" href="<?= tautan('index.php') ?>">Mulai melapor</a>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Nomor tiket</th>
                    <th>Aset</th>
                    <th>Kategori</th>
                    <th>Dilaporkan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftar as $laporan) { ?>
                    <tr>
                        <td><a href="<?= tautan('tiket.php') ?>?nomor=<?= urlencode($laporan->nomorTiket()) ?>"><?= aman($laporan->nomorTiket()) ?></a></td>
                        <td><?= aman($laporan->kolom('kode_aset')) ?><br><span class="petunjuk"><?= aman($laporan->lokasiAset()) ?></span></td>
                        <td><?= aman($laporan->kategori()) ?></td>
                        <td><?= aman(format_waktu($laporan->dibuatPada())) ?></td>
                        <td><span class="lencana <?= warna_status($laporan->status()) ?>"><?= aman($laporan->status()) ?></span></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

<?php require __DIR__ . '/inc/kaki.php'; ?>
