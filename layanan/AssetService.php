<?php

require_once __DIR__ . '/../inc/koneksi.php';
require_once __DIR__ . '/../kelas/Asset.php';

class AssetService
{
    public function cariByToken($token)
    {
        if (trim((string) $token) === '') {
            return null;
        }

        $kueri = basis_data()->prepare("SELECT * FROM aset WHERE token_qr = ? AND status_aset = 'aktif'");
        $kueri->execute([$token]);
        $baris = $kueri->fetch();

        return $baris === false ? null : new Asset($baris);
    }

    public function cariById($id)
    {
        $kueri = basis_data()->prepare('SELECT * FROM aset WHERE id = ?');
        $kueri->execute([(int) $id]);
        $baris = $kueri->fetch();

        return $baris === false ? null : new Asset($baris);
    }

    public function semua()
    {
        $kueri = basis_data()->query('SELECT * FROM aset ORDER BY kode_aset');
        $daftar = [];

        foreach ($kueri->fetchAll() as $baris) {
            $daftar[] = new Asset($baris);
        }

        return $daftar;
    }

    public function tambah(array $data)
    {
        $galat = [];

        foreach (['kode_aset', 'nama_aset', 'kategori', 'gedung', 'lantai', 'ruang'] as $ruas) {
            if (trim((string) ($data[$ruas] ?? '')) === '') {
                $galat[] = 'Ruas ' . str_replace('_', ' ', $ruas) . ' wajib diisi.';
            }
        }

        if ($galat !== []) {
            return [null, $galat];
        }

        $cek = basis_data()->prepare('SELECT COUNT(*) FROM aset WHERE kode_aset = ?');
        $cek->execute([$data['kode_aset']]);

        if ((int) $cek->fetchColumn() > 0) {
            return [null, ['Kode aset ' . $data['kode_aset'] . ' sudah terdaftar.']];
        }

        $simpan = basis_data()->prepare(
            'INSERT INTO aset (kode_aset, nama_aset, kategori, gedung, lantai, ruang, token_qr, status_aset)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $simpan->execute([
            $data['kode_aset'],
            $data['nama_aset'],
            $data['kategori'],
            $data['gedung'],
            $data['lantai'],
            $data['ruang'],
            Asset::terbitkanToken(),
            'aktif',
        ]);

        return [$this->cariById(basis_data()->lastInsertId()), []];
    }
}
