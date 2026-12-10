<?php

require_once __DIR__ . '/koneksi.php';

if (!isset($_POST['daftar'])) {
    http_response_code(403);
    die('Akses dilarang.');
}

$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenisKelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolahAsal = trim($_POST['sekolah_asal'] ?? '');

if (
    $nama === '' ||
    $alamat === '' ||
    $jenisKelamin === '' ||
    $agama === '' ||
    $sekolahAsal === ''
) {
    header('Location: index.php?status=data-tidak-lengkap');
    exit;
}

$sql = 'INSERT INTO calon_siswa
        (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUES (?, ?, ?, ?, ?)';

$query = null;

try {
    $query = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param(
        $query,
        'sssss',
        $nama,
        $alamat,
        $jenisKelamin,
        $agama,
        $sekolahAsal
    );
    $saved = mysqli_stmt_execute($query);
} catch (mysqli_sql_exception $error) {
    error_log('Gagal menyimpan data: ' . $error->getMessage());
    if ($query instanceof mysqli_stmt) {
        mysqli_stmt_close($query);
    }
    mysqli_close($db);
    header('Location: index.php?status=gagal');
    exit;
}

if ($saved) {
    header('Location: index.php?status=sukses');
} else {
    error_log('Gagal menyimpan data: ' . mysqli_stmt_error($query));
    header('Location: index.php?status=gagal');
}

if ($query instanceof mysqli_stmt) {
    mysqli_stmt_close($query);
}
mysqli_close($db);
