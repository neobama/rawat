<?php

require_once __DIR__ . '/kendali/ReportController.php';

$kendali = new ReportController();
$jalur = $kendali->berkasFoto(basename($_GET['berkas'] ?? ''));

if (!is_file($jalur)) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$pengenal = new finfo(FILEINFO_MIME_TYPE);
$tipe = $pengenal->file($jalur);

if (!in_array($tipe, ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(415);
    exit('Format berkas tidak didukung.');
}

header('Content-Type: ' . $tipe);
header('Content-Length: ' . filesize($jalur));
readfile($jalur);
