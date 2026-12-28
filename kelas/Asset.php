<?php

class Asset
{
    private $id;
    private $kode;
    private $nama;
    private $kategori;
    private $gedung;
    private $lantai;
    private $ruang;
    private $tokenQR;
    private $aktif;

    public function __construct(array $baris)
    {
        $this->id = (int) $baris['id'];
        $this->kode = $baris['kode_aset'];
        $this->nama = $baris['nama_aset'];
        $this->kategori = $baris['kategori'];
        $this->gedung = $baris['gedung'];
        $this->lantai = $baris['lantai'];
        $this->ruang = $baris['ruang'];
        $this->tokenQR = $baris['token_qr'];
        $this->aktif = $baris['status_aset'] === 'aktif';
    }

    public static function terbitkanToken()
    {
        return bin2hex(random_bytes(8));
    }

    public function lokasiLengkap()
    {
        return 'Gd. ' . $this->gedung . ' / Lt. ' . $this->lantai . ' / R. ' . $this->ruang;
    }

    public function id()
    {
        return $this->id;
    }

    public function kode()
    {
        return $this->kode;
    }

    public function nama()
    {
        return $this->nama;
    }

    public function kategori()
    {
        return $this->kategori;
    }

    public function gedung()
    {
        return $this->gedung;
    }

    public function lantai()
    {
        return $this->lantai;
    }

    public function ruang()
    {
        return $this->ruang;
    }

    public function tokenQR()
    {
        return $this->tokenQR;
    }

    public function aktif()
    {
        return $this->aktif;
    }
}
