<?php

require_once __DIR__ . '/Status.php';

class Report
{
    const KATEGORI = [
        'Proyektor tidak menyala',
        'Pendingin ruangan bermasalah',
        'Lampu mati',
        'Kerusakan meja atau kursi',
        'Saluran air tersumbat',
        'Jaringan internet terputus',
        'Lainnya',
    ];

    const PANJANG_KETERANGAN_MINIMAL = 10;

    private $id;
    private $nomorTiket;
    private $asetId;
    private $pelaporId;
    private $kategori;
    private $keterangan;
    private $fotoPath;
    private $status;
    private $dibuatPada;
    private $ditutupPada;
    private $tambahan;

    public function __construct(array $baris)
    {
        $this->id = (int) $baris['id'];
        $this->nomorTiket = $baris['nomor_tiket'];
        $this->asetId = (int) $baris['aset_id'];
        $this->pelaporId = (int) $baris['pelapor_id'];
        $this->kategori = $baris['kategori_kerusakan'];
        $this->keterangan = $baris['keterangan'];
        $this->fotoPath = $baris['berkas_foto'];
        $this->status = $baris['status'];
        $this->dibuatPada = $baris['dibuat_pada'];
        $this->ditutupPada = $baris['ditutup_pada'];
        $this->tambahan = $baris;
    }

    public function transisiSah($baru)
    {
        return in_array($baru, Status::lanjutanDari($this->status), true);
    }

    public function ubahStatus($baru, $alasan)
    {
        if (!$this->transisiSah($baru)) {
            return false;
        }

        if ($baru === Status::DITOLAK && trim((string) $alasan) === '') {
            return false;
        }

        $this->status = $baru;

        if (Status::akhir($baru)) {
            $this->ditutupPada = date('Y-m-d H:i:s');
        }

        return true;
    }

    public function durasiPenyelesaian()
    {
        if ($this->ditutupPada === null) {
            return null;
        }

        $mulai = strtotime($this->dibuatPada);
        $tutup = strtotime($this->ditutupPada);

        return (int) round(($tutup - $mulai) / 3600);
    }

    public static function kategoriSah($kategori)
    {
        return in_array($kategori, self::KATEGORI, true);
    }

    public function id()
    {
        return $this->id;
    }

    public function nomorTiket()
    {
        return $this->nomorTiket;
    }

    public function asetId()
    {
        return $this->asetId;
    }

    public function pelaporId()
    {
        return $this->pelaporId;
    }

    public function kategori()
    {
        return $this->kategori;
    }

    public function keterangan()
    {
        return $this->keterangan;
    }

    public function fotoPath()
    {
        return $this->fotoPath;
    }

    public function status()
    {
        return $this->status;
    }

    public function dibuatPada()
    {
        return $this->dibuatPada;
    }

    public function ditutupPada()
    {
        return $this->ditutupPada;
    }

    public function kolom($nama)
    {
        return $this->tambahan[$nama] ?? null;
    }

    public function lokasiAset()
    {
        return 'Gd. ' . $this->kolom('gedung')
            . ' / Lt. ' . $this->kolom('lantai')
            . ' / R. ' . $this->kolom('ruang');
    }
}
