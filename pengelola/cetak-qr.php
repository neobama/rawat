<?php

require_once __DIR__ . '/../kendali/AssetController.php';

$kendali = new AssetController();
$daftar_aset = $kendali->penanda($_GET['id'] ?? '');

$judul_halaman = 'Cetak Penanda QR';
require __DIR__ . '/../inc/kepala.php';

?>

<div class="tanpa-cetak">
    <h1>Cetak penanda QR</h1>
    <p class="penjelas">
        Penanda dicetak pada stiker vinil tahan cuaca lalu dipasang pada titik aset. Setiap penanda memuat
        tautan pelaporan beserta token aset, serta kode dan lokasi yang terbaca manusia sebagai cadangan.
    </p>
    <p>
        <button onclick="window.print()">Cetak halaman</button>
        <a class="tombol tombol-garis" href="<?= tautan('pengelola/aset.php') ?>">Kembali ke data aset</a>
    </p>
</div>

<div class="kisi-penanda">
    <?php foreach ($daftar_aset as $aset) { ?>
        <?php $alamat = alamat_penuh('lapor.php') . '?token=' . urlencode($aset->tokenQR()); ?>
        <div class="penanda">
            <h3>RAWAT</h3>
            <p class="ajakan">Fasilitas rusak? Pindai di sini</p>
            <div class="kotak-qr" data-alamat="<?= aman($alamat) ?>"></div>
            <div class="kode"><?= aman($aset->kode()) ?></div>
            <div class="lokasi"><?= aman($aset->nama()) ?></div>
            <div class="lokasi"><?= aman($aset->lokasiLengkap()) ?></div>
        </div>
    <?php } ?>
</div>

<script src="<?= tautan('aset/qrcode.js') ?>"></script>
<script>
document.querySelectorAll('.kotak-qr').forEach(function (kotak) {
    var alamat = kotak.dataset.alamat;

    if (typeof qrcode !== 'function') {
        kotak.textContent = alamat;
        return;
    }

    var sandi = qrcode(0, 'M');
    sandi.addData(alamat);
    sandi.make();
    kotak.innerHTML = sandi.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
    kotak.querySelector('svg').setAttribute('width', '150');
    kotak.querySelector('svg').setAttribute('height', '150');
});
</script>

<?php require __DIR__ . '/../inc/kaki.php'; ?>
