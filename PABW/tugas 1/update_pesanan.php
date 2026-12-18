<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requirePostRequest();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

$existing = $pdo->prepare('SELECT id_pemesanan FROM pemesanan WHERE id_pemesanan = ?');
$existing->execute([$id]);
if (!$existing->fetch()) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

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
    $data = $result['data'];
    $data['id_pemesanan'] = $id;
    $statement = $pdo->prepare(
        'UPDATE pemesanan
         SET id_paket = :id_paket, nama_pemesan = :nama_pemesan, nomor_telepon = :nomor_telepon,
             waktu_perjalanan = :waktu_perjalanan, jumlah_peserta = :jumlah_peserta,
             penginapan = :penginapan, transportasi = :transportasi, makanan = :makanan,
             harga_paket = :harga_paket, jumlah_tagihan = :jumlah_tagihan
         WHERE id_pemesanan = :id_pemesanan'
    );
    $statement->execute($data);
    header('Location: daftar_pesanan.php?updated=1');
    exit;
}

$pageTitle = 'Edit Pemesanan';
require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Perbarui perjalanan</p>
        <h1>Edit Pemesanan</h1>
        <p>Perbaiki data berikut agar perubahan dapat disimpan.</p>
    </div>
    <section class="app-panel">
        <?php renderOrderForm($packages, $order, $errors, 'update_pesanan.php?id=' . (int) $id, 'Simpan Perubahan'); ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
