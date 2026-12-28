<?php

require_once __DIR__ . '/Controller.php';

class AuthController extends Controller
{
    public function formMasuk()
    {
        $pengguna = $this->penggunaAktif();

        if ($pengguna !== null) {
            $this->alihkan('index.php');
        }

        return ['galat' => ''];
    }

    public function prosesMasuk($email, $sandi, $tujuan)
    {
        $pengguna = $this->auth->masuk($email, $sandi);

        if ($pengguna === null) {
            return ['galat' => 'Email atau kata sandi tidak cocok.'];
        }

        if ($tujuan !== '' && str_starts_with($tujuan, '/')) {
            header('Location: ' . $tujuan);
            exit;
        }

        $this->alihkan($pengguna->berperan(Peran::PENGELOLA) ? 'pengelola/index.php' : 'index.php');
    }

    public function keluar()
    {
        $this->auth->keluar();
        $this->alihkan('index.php');
    }

    public function beranda()
    {
        return ['pengguna' => $this->penggunaAktif()];
    }
}
