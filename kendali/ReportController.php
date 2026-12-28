<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../layanan/ReportService.php';
require_once __DIR__ . '/../layanan/AssetService.php';

class ReportController extends Controller
{
    private $laporan;
    private $aset;

    public function __construct()
    {
        parent::__construct();
        $this->laporan = new ReportService();
        $this->aset = new AssetService();
    }

    public function formLapor($token)
    {
        $pengguna = $this->wajibMasuk(Peran::PELAPOR);

        return [
            'pengguna' => $pengguna,
            'aset' => $this->aset->cariByToken($token),
            'galat' => [],
        ];
    }

    public function kirimLapor($token, array $masukan, $berkasFoto)
    {
        $pengguna = $this->wajibMasuk(Peran::PELAPOR);
        $aset = $this->aset->cariByToken($token);

        if ($aset === null) {
            return ['pengguna' => $pengguna, 'aset' => null, 'galat' => []];
        }

        list($nomorTiket, $galat) = $this->laporan->simpanLaporan($aset, $pengguna->id(), $masukan, $berkasFoto);

        if ($nomorTiket === null) {
            return ['pengguna' => $pengguna, 'aset' => $aset, 'galat' => $galat];
        }

        $this->alihkan('tiket.php', ['nomor' => $nomorTiket, 'baru' => 1]);
    }

    public function tiket($nomor)
    {
        $pengguna = $this->wajibMasuk();
        $laporan = $this->laporan->cariByNomorTiket($nomor);

        if ($laporan === null) {
            $this->tolak('Nomor tiket tidak ditemukan.', 404);
        }

        if ($pengguna->berperan(Peran::PELAPOR) && $laporan->pelaporId() !== $pengguna->id()) {
            $this->tolak('Laporan ini bukan milik akun Anda.');
        }

        return [
            'pengguna' => $pengguna,
            'laporan' => $laporan,
            'riwayat' => $this->laporan->riwayat($laporan->id()),
        ];
    }

    public function laporanSaya()
    {
        $pengguna = $this->wajibMasuk(Peran::PELAPOR);

        return [
            'pengguna' => $pengguna,
            'daftar' => $this->laporan->milikPelapor($pengguna->id()),
        ];
    }

    public function dashboard($status)
    {
        $pengguna = $this->wajibMasuk(Peran::PENGELOLA);

        return [
            'pengguna' => $pengguna,
            'daftar' => $this->laporan->daftar($status),
            'rekap' => $this->laporan->rekapitulasi(),
            'saringan' => $status,
        ];
    }

    public function detail($id)
    {
        $pengguna = $this->wajibMasuk(Peran::PENGELOLA);
        $laporan = $this->laporan->cariById($id);

        if ($laporan === null) {
            $this->tolak('Laporan tidak ditemukan.', 404);
        }

        return [
            'pengguna' => $pengguna,
            'laporan' => $laporan,
            'riwayat' => $this->laporan->riwayat($laporan->id()),
            'lanjutan' => Status::lanjutanDari($laporan->status()),
            'galat' => '',
        ];
    }

    public function perbaruiStatus($id, $statusBaru, $catatan)
    {
        $tampilan = $this->detail($id);
        $galat = $this->laporan->ubahStatus($tampilan['laporan'], $statusBaru, $catatan, $tampilan['pengguna']->id());

        if ($galat !== null) {
            $tampilan['galat'] = $galat;

            return $tampilan;
        }

        $this->alihkan('pengelola/detail.php', ['id' => $id, 'ubah' => 1]);
    }

    public function berkasFoto($nama)
    {
        $pengguna = $this->wajibMasuk();
        $laporan = $this->laporan->cariByNomorTiket($_GET['nomor'] ?? '');

        if ($laporan === null || $laporan->fotoPath() !== $nama) {
            $this->tolak('Foto tidak ditemukan.', 404);
        }

        if ($pengguna->berperan(Peran::PELAPOR) && $laporan->pelaporId() !== $pengguna->id()) {
            $this->tolak('Foto ini bukan milik akun Anda.');
        }

        return PenyimpananBerkas::jalur($nama);
    }
}
