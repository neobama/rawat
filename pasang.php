<?php

require_once __DIR__ . '/inc/fungsi.php';
require_once __DIR__ . '/kelas/Asset.php';
require_once __DIR__ . '/kelas/Status.php';

if (php_sapi_name() !== 'cli' && file_exists(BERKAS_BASIS_DATA)) {
    exit('Basis data sudah ada. Hapus data/rawat.sqlite lebih dulu bila ingin memasang ulang.');
}

if (file_exists(BERKAS_BASIS_DATA)) {
    unlink(BERKAS_BASIS_DATA);
}

$pdo = basis_data();
$pdo->exec(file_get_contents(__DIR__ . '/skema.sql'));

$daftar_pengguna = [
    ['Rifa Nabila', 'rifa@kampus.ac.id', 'pelapor123', 'pelapor', 'Teknik Informatika'],
    ['Justin Chandra', 'justin@kampus.ac.id', 'pelapor123', 'pelapor', 'Sistem Informasi'],
    ['Budi Hartono', 'budi@kampus.ac.id', 'kelola123', 'pengelola', 'Sarana dan Prasarana'],
];

$simpan_pengguna = $pdo->prepare(
    'INSERT INTO pengguna (nama, email, sandi, peran, unit, dibuat_pada) VALUES (?, ?, ?, ?, ?, ?)'
);

foreach ($daftar_pengguna as $baris) {
    $simpan_pengguna->execute([
        $baris[0],
        $baris[1],
        password_hash($baris[2], PASSWORD_DEFAULT),
        $baris[3],
        $baris[4],
        waktu_sekarang(),
    ]);
}

$daftar_aset = [
    ['A-03-312-PRJ-01', 'Proyektor Epson EB-X51', 'Proyektor', 'A', '3', '312'],
    ['A-03-312-AC-01', 'Pendingin Ruangan 1 PK', 'Pendingin Ruangan', 'A', '3', '312'],
    ['A-03-313-PRJ-01', 'Proyektor Epson EB-X51', 'Proyektor', 'A', '3', '313'],
    ['A-04-410-PRJ-02', 'Proyektor BenQ MS550', 'Proyektor', 'A', '4', '410'],
    ['A-02-TLT-02', 'Kran Wastafel Toilet Pria', 'Sanitasi', 'A', '2', 'Toilet'],
    ['A-01-101-AC-01', 'Pendingin Ruangan 2 PK', 'Pendingin Ruangan', 'A', '1', '101'],
    ['B-01-AC-04', 'Pendingin Ruangan Laboratorium', 'Pendingin Ruangan', 'B', '1', 'Lab Jaringan'],
    ['B-02-LFT-01', 'Lift Penumpang Sisi Barat', 'Lift', 'B', '2', 'Lobi'],
    ['B-03-TLT-05', 'Kloset Toilet Wanita', 'Sanitasi', 'B', '3', 'Toilet'],
    ['B-01-LMP-07', 'Lampu Koridor Blok B', 'Penerangan', 'B', '1', 'Koridor'],
];

$simpan_aset = $pdo->prepare(
    'INSERT INTO aset (kode_aset, nama_aset, kategori, gedung, lantai, ruang, token_qr)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);

foreach ($daftar_aset as $baris) {
    $simpan_aset->execute([$baris[0], $baris[1], $baris[2], $baris[3], $baris[4], $baris[5], Asset::terbitkanToken()]);
}

$contoh_laporan = [
    ['A-03-312-PRJ-01', 1, 'Proyektor tidak menyala', 'Lampu indikator menyala merah dan tidak ada gambar yang keluar.', 'Selesai', '-6 day'],
    ['B-01-AC-04', 2, 'Pendingin ruangan bermasalah', 'Udara tidak dingin sejak pagi, laboratorium terasa pengap.', 'Dalam Pengerjaan', '-2 day'],
    ['A-02-TLT-02', 1, 'Saluran air tersumbat', 'Air menggenang di wastafel dan tidak turun.', 'Diverifikasi', '-1 day'],
    ['B-01-LMP-07', 2, 'Lampu mati', 'Tiga titik lampu koridor mati sehingga gelap pada sore hari.', 'Diterima', '-4 hour'],
];

$cari_aset = $pdo->prepare('SELECT id FROM aset WHERE kode_aset = ?');
$simpan_laporan = $pdo->prepare(
    'INSERT INTO laporan (nomor_tiket, aset_id, pelapor_id, kategori_kerusakan, keterangan, status, dibuat_pada, ditutup_pada)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);

$urutan = 1;

foreach ($contoh_laporan as $baris) {
    $cari_aset->execute([$baris[0]]);
    $aset_id = (int) $cari_aset->fetchColumn();

    $dibuat = date('Y-m-d H:i:s', strtotime($baris[5]));
    $ditutup = $baris[4] === 'Selesai' ? date('Y-m-d H:i:s', strtotime($baris[5] . ' +5 hour')) : null;
    $nomor = sprintf('RWT-%s-%04d', date('Y'), $urutan);

    $simpan_laporan->execute([$nomor, $aset_id, $baris[1], $baris[2], $baris[3], $baris[4], $dibuat, $ditutup]);

    $laporan_id = (int) $pdo->lastInsertId();
    $tangga_status = ['Diterima', 'Diverifikasi', 'Dalam Pengerjaan', 'Selesai'];
    $batas = array_search($baris[4], $tangga_status, true);

    if ($batas === false) {
        $batas = 0;
    }

    for ($i = 0; $i <= $batas; $i++) {
        $pengelola_id = $i === 0 ? null : 3;
        $catatan = $i === 0 ? 'Laporan masuk melalui pemindaian penanda QR.' : null;
        $status_lama = $i === 0 ? null : $tangga_status[$i - 1];

        $pdo->prepare(
            'INSERT INTO riwayat_laporan (laporan_id, pengelola_id, status_lama, status_baru, catatan, dibuat_pada)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $laporan_id,
            $pengelola_id,
            $status_lama,
            $tangga_status[$i],
            $catatan,
            date('Y-m-d H:i:s', strtotime($baris[5] . ' +' . ($i * 2) . ' hour')),
        ]);
    }

    $urutan++;
}

$pesan = "Basis data Rawat berhasil dipasang.\n"
    . "Pelapor   : rifa@kampus.ac.id / pelapor123\n"
    . "Pengelola : budi@kampus.ac.id / kelola123\n";

if (php_sapi_name() === 'cli') {
    echo $pesan;
} else {
    echo '<pre>' . aman($pesan) . '</pre><p><a href="masuk.php">Masuk ke aplikasi</a></p>';
}
