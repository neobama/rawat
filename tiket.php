<?php

require_once __DIR__ . '/kendali/ReportController.php';

$kendali = new ReportController();
$nomor = trim($_GET['nomor'] ?? '');
$baru = isset($_GET['baru']);

$tampilan = $kendali->tiket($nomor);

$pengguna = $tampilan['pengguna'];
$laporan = $tampilan['laporan'];
$daftar_riwayat = $tampilan['riwayat'];

$judul_halaman = 'Pelacakan Laporan';
require __DIR__ . '/inc/kepala.php';

?>

<?php if ($baru) { ?>
    <div class="pesan pesan-benar">
        Laporan berhasil dikirim. Simpan nomor tiket <strong><?= aman($laporan->nomorTiket()) ?></strong>
        untuk memantau penanganannya.
    </div>
<?php } ?>

<div class="sempit">
    <h1>Tiket <?= aman($laporan->nomorTiket()) ?></h1>
    <p class="penjelas">
        <span class="lencana <?= warna_status($laporan->status()) ?>"><?= aman($laporan->status()) ?></span>
        &nbsp;Dilaporkan <?= aman(format_waktu($laporan->dibuatPada())) ?>
    </p>

    <div class="panel">
        <h2>Rincian laporan</h2>
        <table>
            <tr><th>Aset</th><td><?= aman($laporan->kolom('kode_aset')) ?> &middot; <?= aman($laporan->kolom('nama_aset')) ?></td></tr>
            <tr><th>Lokasi</th><td><?= aman($laporan->lokasiAset()) ?></td></tr>
            <tr><th>Kategori</th><td><?= aman($laporan->kategori()) ?></td></tr>
            <tr><th>Keterangan</th><td><?= nl2br(aman($laporan->keterangan())) ?></td></tr>
            <tr><th>Pelapor</th><td><?= aman($laporan->kolom('nama_pelapor')) ?></td></tr>
            <tr><th>Selesai pada</th><td><?= aman(format_waktu($laporan->ditutupPada())) ?></td></tr>
            <?php if ($laporan->durasiPenyelesaian() !== null) { ?>
                <tr><th>Durasi penanganan</th><td><?= (int) $laporan->durasiPenyelesaian() ?> jam</td></tr>
            <?php } ?>
        </table>

        <?php if ($laporan->fotoPath() !== null) { ?>
            <p style="margin-top:16px">
                <img class="foto"
                     src="<?= tautan('foto.php') ?>?nomor=<?= urlencode($laporan->nomorTiket()) ?>&amp;berkas=<?= urlencode($laporan->fotoPath()) ?>"
                     alt="Foto kerusakan">
            </p>
        <?php } ?>
    </div>

    <div class="panel">
        <h2>Riwayat penanganan</h2>
        <ul class="linimasa">
            <?php foreach ($daftar_riwayat as $langkah) { ?>
                <li>
                    <strong><?= aman($langkah['status_baru']) ?></strong>
                    <span class="waktu"><?= aman(format_waktu($langkah['dibuat_pada'])) ?><?= $langkah['nama_pengelola'] ? ' &middot; ' . aman($langkah['nama_pengelola']) : '' ?></span>
                    <?php if (!empty($langkah['catatan'])) { ?>
                        <span class="catatan"><?= aman($langkah['catatan']) ?></span>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    </div>

    <a class="tombol tombol-garis" href="<?= tautan($pengguna->berperan(Peran::PENGELOLA) ? 'pengelola/index.php' : 'laporan-saya.php') ?>">
        Kembali
    </a>
</div>

<?php require __DIR__ . '/inc/kaki.php'; ?>
