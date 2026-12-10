<?php

$server = 'localhost';
$user = 'root';
$password = '';
$namaDatabase = 'pendaftaran_siswa';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = mysqli_connect($server, $user, $password, $namaDatabase);
    mysqli_set_charset($db, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log('Gagal terhubung dengan database: ' . $error->getMessage());
    http_response_code(500);
    die('Gagal terhubung dengan database.');
}
