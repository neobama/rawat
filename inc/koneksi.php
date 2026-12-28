<?php

define('BERKAS_BASIS_DATA', __DIR__ . '/../data/rawat.sqlite');
define('FOLDER_UNGGAHAN', __DIR__ . '/../data/unggahan');
define('BATAS_UKURAN_FOTO', 2 * 1024 * 1024);

function basis_data()
{
    static $pdo = null;

    if ($pdo === null) {
        $folder = dirname(BERKAS_BASIS_DATA);

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $pdo = new PDO('sqlite:' . BERKAS_BASIS_DATA);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    return $pdo;
}
