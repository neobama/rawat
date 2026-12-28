<?php

require_once __DIR__ . '/../inc/koneksi.php';

class ReportProgress
{
    private $id;
    private $laporanId;
    private $pengelolaId;
    private $statusLama;
    private $statusBaru;
    private $catatan;
    private $waktu;

    public function __construct($laporanId, $pengelolaId, $statusLama, $statusBaru, $catatan)
    {
        $this->id = null;
        $this->laporanId = (int) $laporanId;
        $this->pengelolaId = $pengelolaId === null ? null : (int) $pengelolaId;
        $this->statusLama = $statusLama;
        $this->statusBaru = $statusBaru;
        $this->catatan = $catatan === '' ? null : $catatan;
        $this->waktu = date('Y-m-d H:i:s');
    }

    public function catat()
    {
        $kueri = basis_data()->prepare(
            'INSERT INTO riwayat_laporan (laporan_id, pengelola_id, status_lama, status_baru, catatan, dibuat_pada)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $kueri->execute([
            $this->laporanId,
            $this->pengelolaId,
            $this->statusLama,
            $this->statusBaru,
            $this->catatan,
            $this->waktu,
        ]);

        $this->id = (int) basis_data()->lastInsertId();
    }

    public function id()
    {
        return $this->id;
    }

    public function statusLama()
    {
        return $this->statusLama;
    }

    public function statusBaru()
    {
        return $this->statusBaru;
    }

    public function catatan()
    {
        return $this->catatan;
    }

    public function waktu()
    {
        return $this->waktu;
    }
}
