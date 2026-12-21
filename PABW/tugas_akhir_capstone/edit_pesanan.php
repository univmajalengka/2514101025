<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

$statement = $pdo->prepare('SELECT * FROM pemesanan WHERE id_pemesanan = ?');
$statement->execute([$id]);
$order = $statement->fetch();
if (!$order) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

$order['id_paket'] = (string) $order['id_paket'];
foreach (['penginapan', 'transportasi', 'makanan'] as $service) {
    $order[$service] = (string) $order[$service];
}
$packages = $pdo->query('SELECT id_paket, nama_paket, deskripsi FROM paket_wisata ORDER BY id_paket')
    ->fetchAll();
$errors = [];
$pageTitle = 'Edit Pemesanan';

require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Perbarui perjalanan</p>
        <h1>Edit Pemesanan</h1>
        <p>Ubah data yang diperlukan. Harga dan jumlah tagihan akan dihitung ulang.</p>
    </div>
    <section class="app-panel">
        <?php renderOrderForm($packages, $order, $errors, 'update_pesanan.php?id=' . (int) $id, 'Simpan Perubahan'); ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
