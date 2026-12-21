<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requirePostRequest();

$pageTitle = 'Form Pemesanan';
$packages = $pdo->query('SELECT id_paket, nama_paket, deskripsi FROM paket_wisata ORDER BY id_paket')
    ->fetchAll();
$order = $_POST;
$errors = [];

if (!verifyCsrfToken(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
    http_response_code(400);
    $errors['csrf'] = 'Sesi formulir tidak valid atau telah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
} else {
    $result = validateOrder($_POST, $pdo);
    $errors = $result['errors'];
}

if (!$errors) {
    $statement = $pdo->prepare(
        'INSERT INTO pemesanan
            (id_paket, nama_pemesan, nomor_telepon, waktu_perjalanan, jumlah_peserta,
             penginapan, transportasi, makanan, harga_paket, jumlah_tagihan)
         VALUES
            (:id_paket, :nama_pemesan, :nomor_telepon, :waktu_perjalanan, :jumlah_peserta,
             :penginapan, :transportasi, :makanan, :harga_paket, :jumlah_tagihan)'
    );
    $statement->execute($result['data']);
    header('Location: daftar_pesanan.php?saved=1');
    exit;
}

require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Rencanakan petualanganmu</p>
        <h1>Form Pemesanan</h1>
        <p>Perbaiki data berikut agar pemesanan dapat disimpan.</p>
    </div>
    <section class="app-panel">
        <?php renderOrderForm($packages, $order, $errors, 'simpan_pemesanan.php', 'Simpan Pemesanan'); ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
