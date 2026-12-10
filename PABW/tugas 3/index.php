<?php

$status = $_GET['status'] ?? '';

$messages = [
    'sukses' => 'Pendaftaran berhasil disimpan.',
    'gagal' => 'Pendaftaran gagal disimpan. Periksa konfigurasi database dan log aplikasi.',
    'data-tidak-lengkap' => 'Data belum lengkap. Silakan isi semua kolom.',
];

$message = $messages[$status] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran</title>
</head>
<body>
    <?php if ($message !== null): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <a href="Form-daftar.php">Kembali ke Formulir Pendaftaran</a>
</body>
</html>
