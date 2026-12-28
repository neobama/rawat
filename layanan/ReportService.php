<?php

require_once __DIR__ . '/../inc/koneksi.php';
require_once __DIR__ . '/../kelas/Report.php';
require_once __DIR__ . '/../kelas/ReportProgress.php';
require_once __DIR__ . '/../kelas/Status.php';
require_once __DIR__ . '/PenyimpananBerkas.php';

class ReportService
{
    public function validasi(array $data)
    {
        $galat = [];

        if (!Report::kategoriSah($data['kategori'] ?? '')) {
            $galat[] = 'Pilih kategori kerusakan terlebih dahulu.';
        }

        $keterangan = trim((string) ($data['keterangan'] ?? ''));

        if (mb_strlen($keterangan) < Report::PANJANG_KETERANGAN_MINIMAL) {
            $galat[] = 'Keterangan kerusakan minimal ' . Report::PANJANG_KETERANGAN_MINIMAL
                . ' karakter agar petugas memahami kondisinya.';
        }

        return $galat;
    }

    public function simpanLaporan(Asset $aset, $pelaporId, array $data, $berkasFoto)
    {
        $galat = $this->validasi($data);

        if ($galat !== []) {
            return [null, $galat];
        }

        list($namaFoto, $galatFoto) = PenyimpananBerkas::simpanFoto($berkasFoto);

        if ($galatFoto !== null) {
            return [null, [$galatFoto]];
        }

        $pdo = basis_data();
        $pdo->beginTransaction();

        try {
            $nomorTiket = $this->terbitkanNomorTiket();

            $simpan = $pdo->prepare(
                'INSERT INTO laporan
                 (nomor_tiket, aset_id, pelapor_id, kategori_kerusakan, keterangan, berkas_foto, status, dibuat_pada)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $simpan->execute([
                $nomorTiket,
                $aset->id(),
                (int) $pelaporId,
                $data['kategori'],
                trim($data['keterangan']),
                $namaFoto,
                Status::DITERIMA,
                date('Y-m-d H:i:s'),
            ]);

            $laporanId = (int) $pdo->lastInsertId();

            $riwayat = new ReportProgress(
                $laporanId,
                null,
                null,
                Status::DITERIMA,
                'Laporan masuk melalui pemindaian penanda QR.'
            );
            $riwayat->catat();

            $pdo->commit();
        } catch (Throwable $kesalahan) {
            $pdo->rollBack();

            return [null, ['Laporan gagal disimpan. Silakan coba lagi.']];
        }

        return [$nomorTiket, []];
    }

    public function ubahStatus(Report $laporan, $statusBaru, $catatan, $pengelolaId)
    {
        if (!$laporan->transisiSah($statusBaru)) {
            return 'Perubahan status dari ' . $laporan->status() . ' ke ' . $statusBaru . ' tidak diizinkan.';
        }

        if ($statusBaru === Status::DITOLAK && trim((string) $catatan) === '') {
            return 'Penolakan laporan wajib disertai alasan.';
        }

        $statusLama = $laporan->status();

        if (!$laporan->ubahStatus($statusBaru, $catatan)) {
            return 'Perubahan status tidak dapat diproses.';
        }

        $pdo = basis_data();
        $pdo->beginTransaction();

        try {
            $ubah = $pdo->prepare('UPDATE laporan SET status = ?, ditutup_pada = ? WHERE id = ?');
            $ubah->execute([$laporan->status(), $laporan->ditutupPada(), $laporan->id()]);

            $riwayat = new ReportProgress($laporan->id(), $pengelolaId, $statusLama, $statusBaru, trim((string) $catatan));
            $riwayat->catat();

            $pdo->commit();
        } catch (Throwable $kesalahan) {
            $pdo->rollBack();

            return 'Perubahan status gagal disimpan. Silakan coba lagi.';
        }

        return null;
    }

    public function cariById($id)
    {
        $kueri = basis_data()->prepare(
            'SELECT l.*, a.kode_aset, a.nama_aset, a.gedung, a.lantai, a.ruang,
                    p.nama AS nama_pelapor, p.unit AS unit_pelapor
             FROM laporan l
             JOIN aset a ON a.id = l.aset_id
             JOIN pengguna p ON p.id = l.pelapor_id
             WHERE l.id = ?'
        );

        $kueri->execute([(int) $id]);
        $baris = $kueri->fetch();

        return $baris === false ? null : new Report($baris);
    }

    public function cariByNomorTiket($nomor)
    {
        $kueri = basis_data()->prepare(
            'SELECT l.*, a.kode_aset, a.nama_aset, a.gedung, a.lantai, a.ruang,
                    p.nama AS nama_pelapor, p.unit AS unit_pelapor
             FROM laporan l
             JOIN aset a ON a.id = l.aset_id
             JOIN pengguna p ON p.id = l.pelapor_id
             WHERE l.nomor_tiket = ?'
        );

        $kueri->execute([$nomor]);
        $baris = $kueri->fetch();

        return $baris === false ? null : new Report($baris);
    }

    public function milikPelapor($pelaporId)
    {
        $kueri = basis_data()->prepare(
            'SELECT l.*, a.kode_aset, a.nama_aset, a.gedung, a.lantai, a.ruang,
                    p.nama AS nama_pelapor, p.unit AS unit_pelapor
             FROM laporan l
             JOIN aset a ON a.id = l.aset_id
             JOIN pengguna p ON p.id = l.pelapor_id
             WHERE l.pelapor_id = ?
             ORDER BY l.id DESC'
        );

        $kueri->execute([(int) $pelaporId]);

        return $this->bungkus($kueri->fetchAll());
    }

    public function daftar($status = '')
    {
        $sql = 'SELECT l.*, a.kode_aset, a.nama_aset, a.gedung, a.lantai, a.ruang,
                       p.nama AS nama_pelapor, p.unit AS unit_pelapor
                FROM laporan l
                JOIN aset a ON a.id = l.aset_id
                JOIN pengguna p ON p.id = l.pelapor_id';

        $parameter = [];

        if ($status !== '' && isset(Status::ALUR[$status])) {
            $sql .= ' WHERE l.status = ?';
            $parameter[] = $status;
        }

        $sql .= ' ORDER BY l.id DESC';

        $kueri = basis_data()->prepare($sql);
        $kueri->execute($parameter);

        return $this->bungkus($kueri->fetchAll());
    }

    public function riwayat($laporanId)
    {
        $kueri = basis_data()->prepare(
            'SELECT r.*, p.nama AS nama_pengelola
             FROM riwayat_laporan r
             LEFT JOIN pengguna p ON p.id = r.pengelola_id
             WHERE r.laporan_id = ?
             ORDER BY r.id'
        );

        $kueri->execute([(int) $laporanId]);

        return $kueri->fetchAll();
    }

    public function rekapitulasi()
    {
        $hitung = [];

        foreach (array_keys(Status::ALUR) as $status) {
            $hitung[$status] = 0;
        }

        $kueri = basis_data()->query('SELECT status, COUNT(*) AS jumlah FROM laporan GROUP BY status');

        foreach ($kueri->fetchAll() as $baris) {
            $hitung[$baris['status']] = (int) $baris['jumlah'];
        }

        $rata = basis_data()->query(
            "SELECT AVG((julianday(ditutup_pada) - julianday(dibuat_pada)) * 24) AS jam
             FROM laporan WHERE ditutup_pada IS NOT NULL AND status = 'Selesai'"
        )->fetchColumn();

        return [
            'per_status' => $hitung,
            'total' => array_sum($hitung),
            'rata_jam' => $rata === null ? null : round((float) $rata, 1),
            'aset_bermasalah' => $this->asetBermasalah(),
        ];
    }

    public function asetBermasalah($batas = 10)
    {
        $kueri = basis_data()->prepare(
            'SELECT a.kode_aset, a.nama_aset, COUNT(l.id) AS jumlah
             FROM aset a
             JOIN laporan l ON l.aset_id = a.id
             GROUP BY a.id
             ORDER BY jumlah DESC, a.kode_aset
             LIMIT ?'
        );

        $kueri->execute([(int) $batas]);

        return $kueri->fetchAll();
    }

    private function terbitkanNomorTiket()
    {
        $tahun = date('Y');
        $kueri = basis_data()->prepare('SELECT COUNT(*) FROM laporan WHERE nomor_tiket LIKE ?');
        $kueri->execute(['RWT-' . $tahun . '-%']);

        $urutan = (int) $kueri->fetchColumn() + 1;

        return sprintf('RWT-%s-%04d', $tahun, $urutan);
    }

    private function bungkus(array $daftarBaris)
    {
        $daftar = [];

        foreach ($daftarBaris as $baris) {
            $daftar[] = new Report($baris);
        }

        return $daftar;
    }
}
