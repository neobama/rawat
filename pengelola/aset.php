<?php

require_once __DIR__ . '/../kendali/AssetController.php';

$kendali = new AssetController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tampilan = $kendali->tambah([
        'kode_aset' => strtoupper(trim($_POST['kode_aset'] ?? '')),
        'nama_aset' => trim($_POST['nama_aset'] ?? ''),
        'kategori' => trim($_POST['kategori'] ?? ''),
        'gedung' => strtoupper(trim($_POST['gedung'] ?? '')),
        'lantai' => trim($_POST['lantai'] ?? ''),
        'ruang' => trim($_POST['ruang'] ?? ''),
    ]);
} else {
    $tampilan = $kendali->daftar();
}

$daftar_aset = $tampilan['daftar'];
$galat = $tampilan['galat'];

$judul_halaman = 'Data Aset';
require __DIR__ . '/../inc/kepala.php';

?>

<h1>Data aset dan penanda QR</h1>
<p class="penjelas">Setiap aset memiliki token acak yang menjadi isi penanda QR. Token tidak memuat kode aset agar tidak dapat ditebak.</p>

<?php if (isset($_GET['tambah'])) { ?>
    <div class="pesan pesan-benar">Aset baru tersimpan. Cetak penanda QR-nya sebelum dipasang di lokasi.</div>
<?php } ?>

<?php foreach ($galat as $pesan) { ?>
    <div class="pesan pesan-salah"><?= aman($pesan) ?></div>
<?php } ?>

<div class="panel">
    <h2>Tambah aset</h2>
    <form method="post">
        <div class="ruas">
            <label for="kode_aset">Kode aset</label>
            <input type="text" id="kode_aset" name="kode_aset" placeholder="A-03-314-PRJ-01" required>
            <p class="petunjuk">Pola kode: gedung, lantai, ruang, kategori, nomor urut.</p>
        </div>

        <div class="ruas">
            <label for="nama_aset">Nama aset</label>
            <input type="text" id="nama_aset" name="nama_aset" required>
        </div>

        <div class="ruas">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" placeholder="Proyektor" required>
        </div>

        <div class="ruas">
            <label for="gedung">Gedung</label>
            <input type="text" id="gedung" name="gedung" placeholder="A" required>
        </div>

        <div class="ruas">
            <label for="lantai">Lantai</label>
            <input type="text" id="lantai" name="lantai" placeholder="3" required>
        </div>

        <div class="ruas">
            <label for="ruang">Ruang</label>
            <input type="text" id="ruang" name="ruang" placeholder="314" required>
        </div>

        <button type="submit">Simpan aset</button>
    </form>
</div>

<div class="panel">
    <h2>Daftar aset terdaftar</h2>
    <p>
        <a class="tombol tombol-garis tombol-kecil" href="<?= tautan('pengelola/cetak-qr.php') ?>">Cetak seluruh penanda QR</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode aset</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Token QR</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_aset as $aset) { ?>
                <tr>
                    <td><?= aman($aset->kode()) ?></td>
                    <td><?= aman($aset->nama()) ?></td>
                    <td><?= aman($aset->lokasiLengkap()) ?></td>
                    <td><code><?= aman($aset->tokenQR()) ?></code></td>
                    <td><a href="<?= tautan('pengelola/cetak-qr.php') ?>?id=<?= (int) $aset->id() ?>">Cetak</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../inc/kaki.php'; ?>
