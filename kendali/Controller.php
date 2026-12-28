<?php

require_once __DIR__ . '/../layanan/AuthService.php';
require_once __DIR__ . '/../kelas/Peran.php';
require_once __DIR__ . '/../inc/fungsi.php';

abstract class Controller
{
    protected $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    protected function wajibMasuk($peran = null)
    {
        $pengguna = $this->auth->penggunaAktif();

        if ($pengguna === null) {
            $tujuan = $_SERVER['REQUEST_URI'] ?? tautan('index.php');
            header('Location: ' . tautan('masuk.php') . '?tujuan=' . urlencode($tujuan));
            exit;
        }

        if ($peran !== null && !$pengguna->berperan($peran)) {
            http_response_code(403);
            exit('Akses ditolak untuk peran ' . aman($pengguna->peran()) . '.');
        }

        return $pengguna;
    }

    protected function penggunaAktif()
    {
        return $this->auth->penggunaAktif();
    }

    protected function alihkan($berkas, array $parameter = [])
    {
        $alamat = tautan($berkas);

        if ($parameter !== []) {
            $alamat .= '?' . http_build_query($parameter);
        }

        header('Location: ' . $alamat);
        exit;
    }

    protected function tolak($pesan, $kode = 403)
    {
        http_response_code($kode);
        exit($pesan);
    }
}
