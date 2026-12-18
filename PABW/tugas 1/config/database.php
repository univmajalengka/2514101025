<?php

$databaseHost = 'localhost';
$databaseName = 'wisata_bromo';
$databaseUser = 'root';
$databasePassword = '';

$dsn = "mysql:host={$databaseHost};dbname={$databaseName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $databaseUser, $databasePassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $error) {
    error_log('Gagal terhubung dengan database wisata_bromo: ' . $error->getMessage());
    http_response_code(500);
    exit('Database wisata_bromo tidak dapat diakses. Pastikan MySQL di XAMPP aktif dan database sudah diimpor.');
}
