<?php

require_once __DIR__ . '/../kendali/ReportController.php';

$kendali = new ReportController();
$saring = $_GET['status'] ?? '';
$tampilan = $kendali->dashboard($saring);

$daftar_laporan = $tampilan['daftar'];
$rekap = $tampilan['rekap'];
$jumlah_status = $rekap['per_status'];
$aset_bermasalah = $rekap['aset_bermasalah'];
$daftar_status = array_keys(Status::ALUR);

$jumlah_terbanyak = 0;

foreach ($aset_bermasalah as $baris) {
    if ((int) $baris['jumlah'] > $jumlah_terbanyak) {
        $jumlah_terbanyak = (int) $baris['jumlah'];
    }
}

$judul_halaman = 'Dashboard Pengelola';
require __DIR__ . '/../inc/kepala.php';

?>

<h1>Dashboard pengelola</h1>
<p class="penjelas">Rekapitulasi laporan kerusakan dan antrean penanganan Unit Sarana dan Prasarana.</p>

<div class="angka-baris">
    <?php foreach ($daftar_status as $status) { ?>
        <a class="angka" href="?status=<?= urlencode($status) ?>" style="text-decoration:none;color:inherit">
            <b><?= (int) $jumlah_status[$status] ?></b>
            <span><?= aman($status) ?></span>
        </a>
    <?php } ?>
</div>

<?php if ($rekap['rata_jam'] !== null) { ?>
    <p class="penjelas">
        Rata-rata durasi penyelesaian laporan berstatus Selesai: <strong><?= aman($rekap['rata_jam']) ?> jam</strong>.
    </p>
<?php } ?>

<div class="panel">
    <h2>Aset dengan laporan terbanyak</h2>
    <?php if (count($aset_bermasalah) === 0) { ?>
        <p>Belum ada laporan yang masuk.</p>
    <?php } else { ?>
        <table>
            <tbody>
                <?php foreach ($aset_bermasalah as $baris) { ?>
                    <tr>
                        <td style="width:34%"><?= aman($baris['kode_aset']) ?></td>
                        <td style="width:36%"><?= aman($baris['nama_aset']) ?></td>
                        <td>
                            <span class="batang" style="width:<?= (int) round(140 * $baris['jumlah'] / max(1, $jumlah_terbanyak)) ?>px"></span>
                            <?= (int) $baris['jumlah'] ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

<div class="panel">
    <h2>Daftar laporan<?= $saring !== '' ? ' &middot; ' . aman($saring) : '' ?></h2>

    <p>
        <a class="tombol tombol-garis tombol-kecil" href="?">Semua</a>
        <?php foreach ($daftar_status as $status) { ?>
            <a class="tombol tombol-garis tombol-kecil" href="?status=<?= urlencode($status) ?>"><?= aman($status) ?></a>
        <?php } ?>
    </p>

    <?php if (count($daftar_laporan) === 0) { ?>
        <p>Tidak ada laporan pada saringan ini.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Tiket</th>
                    <th>Aset dan lokasi</th>
                    <th>Kategori</th>
                    <th>Pelapor</th>
                    <th>Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftar_laporan as $laporan) { ?>
                    <tr>
                        <td><a href="<?= tautan('pengelola/detail.php') ?>?id=<?= (int) $laporan->id() ?>"><?= aman($laporan->nomorTiket()) ?></a></td>
                        <td><?= aman($laporan->kolom('kode_aset')) ?><br><span class="petunjuk"><?= aman($laporan->lokasiAset()) ?></span></td>
                        <td><?= aman($laporan->kategori()) ?></td>
                        <td><?= aman($laporan->kolom('nama_pelapor')) ?></td>
                        <td><?= aman(format_waktu($laporan->dibuatPada())) ?></td>
                        <td><span class="lencana <?= warna_status($laporan->status()) ?>"><?= aman($laporan->status()) ?></span></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

<?php require __DIR__ . '/../inc/kaki.php'; ?>
