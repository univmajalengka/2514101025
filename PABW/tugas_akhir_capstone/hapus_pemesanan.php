<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

$statement = $pdo->prepare(
    'SELECT p.id_pemesanan, p.nama_pemesan, w.nama_paket
     FROM pemesanan AS p
     INNER JOIN paket_wisata AS w ON w.id_paket = p.id_paket
     WHERE p.id_pemesanan = ?'
);
$statement->execute([$id]);
$order = $statement->fetch();
if (!$order) {
    http_response_code(404);
    exit('Pemesanan tidak ditemukan.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
        http_response_code(400);
        $errors[] = 'Sesi konfirmasi tidak valid atau telah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } else {
        $delete = $pdo->prepare('DELETE FROM pemesanan WHERE id_pemesanan = ?');
        $delete->execute([$id]);
        header('Location: daftar_pesanan.php?deleted=1');
        exit;
    }
}

$pageTitle = 'Hapus Pemesanan';
require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Konfirmasi tindakan</p>
        <h1>Hapus Pemesanan</h1>
        <p>Pastikan pesanan yang dipilih sudah benar.</p>
    </div>
    <section class="app-panel confirmation-panel">
        <?php if ($errors): ?>
            <div class="form-errors" role="alert">
                <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p>Apakah Anda yakin ingin menghapus pesanan <strong><?= e($order['nama_pemesan']) ?></strong>
            untuk paket <strong><?= e($order['nama_paket']) ?></strong>?</p>
        <form action="hapus_pemesanan.php?id=<?= (int) $id ?>" method="post" class="form-actions">
            <?= csrfField() ?>
            <button class="primary-button danger-button" type="submit">Ya, Hapus Pesanan</button>
            <a class="secondary-button" href="daftar_pesanan.php">Batal</a>
        </form>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
