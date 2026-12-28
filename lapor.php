<?php

require_once __DIR__ . '/kendali/ReportController.php';

$kendali = new ReportController();
$token = $_GET['token'] ?? $_POST['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tampilan = $kendali->kirimLapor(
        $token,
        ['kategori' => $_POST['kategori'] ?? '', 'keterangan' => $_POST['keterangan'] ?? ''],
        $_FILES['foto'] ?? null
    );
} else {
    $tampilan = $kendali->formLapor($token);
}

$aset = $tampilan['aset'];
$galat = $tampilan['galat'];
$kategori = $_POST['kategori'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';

$judul_halaman = 'Form Pelaporan';

if ($aset === null) {
    require __DIR__ . '/inc/kepala.php';
    echo '<div class="pesan pesan-salah">Penanda QR tidak dikenali. Hubungi Unit Sarana dan Prasarana bila penanda rusak atau hilang.</div>';
    echo '<p><a class="tombol tombol-garis" href="' . tautan('index.php') . '">Kembali ke beranda</a></p>';
    require __DIR__ . '/inc/kaki.php';
    exit;
}

require __DIR__ . '/inc/kepala.php';

?>

<div class="sempit">
    <h1>Form pelaporan kerusakan</h1>
    <p class="penjelas">Identitas aset di bawah ini terbaca otomatis dari penanda QR yang Anda pindai.</p>

    <div class="identitas">
        <div class="kode"><?= aman($aset->kode()) ?></div>
        <div class="lokasi"><?= aman($aset->nama()) ?> &middot; <?= aman($aset->lokasiLengkap()) ?></div>
    </div>

    <?php foreach ($galat as $pesan) { ?>
        <div class="pesan pesan-salah"><?= aman($pesan) ?></div>
    <?php } ?>

    <form class="panel" method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= aman($aset->tokenQR()) ?>">

        <div class="ruas">
            <label for="kategori">Kategori kerusakan</label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih kategori</option>
                <?php foreach (Report::KATEGORI as $pilihan) { ?>
                    <option value="<?= aman($pilihan) ?>" <?= $kategori === $pilihan ? 'selected' : '' ?>>
                        <?= aman($pilihan) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="ruas">
            <label for="keterangan">Keterangan kerusakan</label>
            <textarea id="keterangan" name="keterangan" required><?= aman($keterangan) ?></textarea>
            <p class="petunjuk">Jelaskan apa yang terlihat atau terdengar, dan sejak kapan terjadi.</p>
        </div>

        <div class="ruas">
            <label for="foto">Foto kerusakan</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <p class="petunjuk">Opsional. Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
        </div>

        <button type="submit">Kirim laporan</button>
    </form>
</div>

<?php require __DIR__ . '/inc/kaki.php'; ?>
