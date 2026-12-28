<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../layanan/AssetService.php';

class AssetController extends Controller
{
    private $aset;

    public function __construct()
    {
        parent::__construct();
        $this->aset = new AssetService();
    }

    public function daftar()
    {
        $pengguna = $this->wajibMasuk(Peran::PENGELOLA);

        return [
            'pengguna' => $pengguna,
            'daftar' => $this->aset->semua(),
            'galat' => [],
        ];
    }

    public function tambah(array $masukan)
    {
        $pengguna = $this->wajibMasuk(Peran::PENGELOLA);

        list($baru, $galat) = $this->aset->tambah($masukan);

        if ($baru === null) {
            return [
                'pengguna' => $pengguna,
                'daftar' => $this->aset->semua(),
                'galat' => $galat,
            ];
        }

        $this->alihkan('pengelola/aset.php', ['tambah' => 1]);
    }

    public function penanda($id)
    {
        $this->wajibMasuk(Peran::PENGELOLA);

        if ($id === '') {
            return $this->aset->semua();
        }

        $satu = $this->aset->cariById($id);

        return $satu === null ? [] : [$satu];
    }
}
