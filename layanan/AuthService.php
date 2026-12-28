<?php

require_once __DIR__ . '/../inc/koneksi.php';
require_once __DIR__ . '/../kelas/User.php';

class AuthService
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function masuk($email, $sandi)
    {
        $kueri = basis_data()->prepare('SELECT * FROM pengguna WHERE email = ?');
        $kueri->execute([trim((string) $email)]);
        $baris = $kueri->fetch();

        if ($baris === false) {
            return null;
        }

        $pengguna = new User($baris);

        if (!$pengguna->masuk(trim((string) $email), $sandi)) {
            return null;
        }

        session_regenerate_id(true);
        $_SESSION['pengguna_id'] = $pengguna->id();

        return $pengguna;
    }

    public function keluar()
    {
        $_SESSION = [];
        session_destroy();
    }

    public function penggunaAktif()
    {
        if (empty($_SESSION['pengguna_id'])) {
            return null;
        }

        $kueri = basis_data()->prepare('SELECT * FROM pengguna WHERE id = ?');
        $kueri->execute([$_SESSION['pengguna_id']]);
        $baris = $kueri->fetch();

        return $baris === false ? null : new User($baris);
    }
}
