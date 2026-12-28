<?php

require_once __DIR__ . '/kendali/AuthController.php';

$kendali = new AuthController();
$tujuan = $_GET['tujuan'] ?? '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $tampilan = $kendali->prosesMasuk($email, $_POST['sandi'] ?? '', $_POST['tujuan'] ?? '');
} else {
    $tampilan = $kendali->formMasuk();
}

$galat = $tampilan['galat'];

$judul_halaman = 'Masuk';
require __DIR__ . '/inc/kepala.php';

?>

<div class="sempit">
    <h1>Masuk</h1>
    <p class="penjelas">Gunakan akun kampus Anda untuk melaporkan atau menangani kerusakan fasilitas.</p>

    <?php if ($galat !== '') { ?>
        <div class="pesan pesan-salah"><?= aman($galat) ?></div>
    <?php } ?>

    <form class="panel" method="post">
        <input type="hidden" name="tujuan" value="<?= aman($tujuan) ?>">

        <div class="ruas">
            <label for="email">Email kampus</label>
            <input type="email" id="email" name="email" value="<?= aman($email) ?>" required autofocus>
        </div>

        <div class="ruas">
            <label for="sandi">Kata sandi</label>
            <input type="password" id="sandi" name="sandi" required>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="panel">
        <h2>Akun uji coba</h2>
        <table>
            <tr><th>Peran</th><th>Email</th><th>Kata sandi</th></tr>
            <tr><td>Pelapor</td><td>rifa@kampus.ac.id</td><td>pelapor123</td></tr>
            <tr><td>Pengelola</td><td>budi@kampus.ac.id</td><td>kelola123</td></tr>
        </table>
    </div>
</div>

<?php require __DIR__ . '/inc/kaki.php'; ?>
