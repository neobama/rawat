<?php

require_once __DIR__ . '/../kendali/ReportController.php';

$kendali = new ReportController();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tampilan = $kendali->perbaruiStatus($id, $_POST['status_baru'] ?? '', $_POST['catatan'] ?? '');
} else {
    $tampilan = $kendali->detail($id);
}

$laporan = $tampilan['laporan'];
$daftar_riwayat = $tampilan['riwayat'];
$status_lanjutan = $tampilan['lanjutan'];
$galat = $tampilan['galat'];
$berhasil = isset($_GET['ubah']) ? 'Status laporan berhasil diperbarui.' : '';

$judul_halaman = 'Detail Laporan';
require __DIR__ . '/../inc/kepala.php';

?>

<h1>Tiket <?= aman($laporan->nomorTiket()) ?></h1>
<p class="penjelas">
    <span class="lencana <?= warna_status($laporan->status()) ?>"><?= aman($laporan->status()) ?></span>
    &nbsp;Masuk <?= aman(format_waktu($laporan->dibuatPada())) ?>
</p>

<?php if ($galat !== '') { ?>
    <div class="pesan pesan-salah"><?= aman($galat) ?></div>
<?php } ?>

<?php if ($berhasil !== '') { ?>
    <div class="pesan pesan-benar"><?= aman($berhasil) ?></div>
<?php } ?>

<div class="panel">
    <h2>Rincian laporan</h2>
    <table>
        <tr><th>Aset</th><td><?= aman($laporan->kolom('kode_aset')) ?> &middot; <?= aman($laporan->kolom('nama_aset')) ?></td></tr>
        <tr><th>Lokasi</th><td><?= aman($laporan->lokasiAset()) ?></td></tr>
        <tr><th>Kategori</th><td><?= aman($laporan->kategori()) ?></td></tr>
        <tr><th>Keterangan</th><td><?= nl2br(aman($laporan->keterangan())) ?></td></tr>
        <tr><th>Pelapor</th><td><?= aman($laporan->kolom('nama_pelapor')) ?> &middot; <?= aman($laporan->kolom('unit_pelapor')) ?></td></tr>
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
    <h2>Perbarui status</h2>

    <?php if (count($status_lanjutan) === 0) { ?>
        <p>Laporan ini sudah ditutup pada <?= aman(format_waktu($laporan->ditutupPada())) ?>. Tidak ada perubahan status lanjutan.</p>
    <?php } else { ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= (int) $laporan->id() ?>">

            <div class="ruas">
                <label for="status_baru">Status berikutnya</label>
                <select id="status_baru" name="status_baru" required>
                    <?php foreach ($status_lanjutan as $status) { ?>
                        <option value="<?= aman($status) ?>"><?= aman($status) ?></option>
                    <?php } ?>
                </select>
                <p class="petunjuk">Status hanya dapat berubah mengikuti alur yang ditetapkan, tidak dapat melompat atau mundur.</p>
            </div>

            <div class="ruas">
                <label for="catatan">Catatan penanganan</label>
                <textarea id="catatan" name="catatan" placeholder="Contoh: suku cadang lampu proyektor dipesan."></textarea>
                <p class="petunjuk">Wajib diisi bila laporan ditolak.</p>
            </div>

            <button type="submit">Simpan perubahan</button>
        </form>
    <?php } ?>
</div>

<div class="panel">
    <h2>Riwayat penanganan</h2>
    <ul class="linimasa">
        <?php foreach ($daftar_riwayat as $langkah) { ?>
            <li>
                <strong><?= aman($langkah['status_baru']) ?></strong>
                <span class="waktu">
                    <?= aman(format_waktu($langkah['dibuat_pada'])) ?><?= $langkah['nama_pengelola'] ? ' &middot; ' . aman($langkah['nama_pengelola']) : '' ?>
                    <?= $langkah['status_lama'] ? ' &middot; dari ' . aman($langkah['status_lama']) : '' ?>
                </span>
                <?php if (!empty($langkah['catatan'])) { ?>
                    <span class="catatan"><?= aman($langkah['catatan']) ?></span>
                <?php } ?>
            </li>
        <?php } ?>
    </ul>
</div>

<a class="tombol tombol-garis" href="<?= tautan('pengelola/index.php') ?>">Kembali ke dashboard</a>

<?php require __DIR__ . '/../inc/kaki.php'; ?>
