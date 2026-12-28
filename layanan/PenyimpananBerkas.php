<?php

require_once __DIR__ . '/../inc/koneksi.php';

class PenyimpananBerkas
{
    const TIPE_DIIZINKAN = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function simpanFoto($berkas)
    {
        if (empty($berkas) || $berkas['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if ($berkas['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Foto gagal diunggah.'];
        }

        if ($berkas['size'] > BATAS_UKURAN_FOTO) {
            return [null, 'Ukuran foto melebihi 2 MB.'];
        }

        $pengenal = new finfo(FILEINFO_MIME_TYPE);
        $tipe = $pengenal->file($berkas['tmp_name']);

        if (!isset(self::TIPE_DIIZINKAN[$tipe])) {
            return [null, 'Format foto harus JPG, PNG, atau WEBP.'];
        }

        if (!is_dir(FOLDER_UNGGAHAN)) {
            mkdir(FOLDER_UNGGAHAN, 0775, true);
        }

        $nama = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . self::TIPE_DIIZINKAN[$tipe];

        if (!move_uploaded_file($berkas['tmp_name'], FOLDER_UNGGAHAN . '/' . $nama)) {
            return [null, 'Foto gagal disimpan di server.'];
        }

        return [$nama, null];
    }

    public static function jalur($nama)
    {
        return FOLDER_UNGGAHAN . '/' . basename($nama);
    }
}
