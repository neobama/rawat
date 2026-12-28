<?php

require_once __DIR__ . '/Peran.php';

class User
{
    private $id;
    private $nama;
    private $email;
    private $kataSandiHash;
    private $peran;
    private $unit;

    public function __construct(array $baris)
    {
        $this->id = (int) $baris['id'];
        $this->nama = $baris['nama'];
        $this->email = $baris['email'];
        $this->kataSandiHash = $baris['sandi'];
        $this->peran = $baris['peran'];
        $this->unit = $baris['unit'];
    }

    public function masuk($email, $sandi)
    {
        if ($email !== $this->email) {
            return false;
        }

        return password_verify($sandi, $this->kataSandiHash);
    }

    public function berperan($peran)
    {
        return $this->peran === $peran;
    }

    public function id()
    {
        return $this->id;
    }

    public function nama()
    {
        return $this->nama;
    }

    public function email()
    {
        return $this->email;
    }

    public function peran()
    {
        return $this->peran;
    }

    public function unit()
    {
        return $this->unit;
    }
}
