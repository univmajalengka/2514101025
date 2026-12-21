 <?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Daftar Pesanan';
$statement = $pdo->query(
    'SELECT p.id_pemesanan, p.nama_pemesan, p.nomor_telepon, w.nama_paket,
            p.waktu_perjalanan, p.jumlah_peserta, p.penginapan, p.transportasi,
            p.makanan, p.harga_paket, p.jumlah_tagihan, p.tanggal_pemesanan
     FROM pemesanan AS p
     INNER JOIN paket_wisata AS w ON w.id_paket = p.id_paket
     ORDER BY p.tanggal_pemesanan DESC, p.id_pemesanan DESC'
);
$orders = $statement->fetchAll();
$serviceNames = [
    'penginapan' => 'Penginapan',
    'transportasi' => 'Transportasi',
    'makanan' => 'Makanan',
];

require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Pengelolaan perjalanan</p>
        <h1>Daftar Pesanan</h1>
        <p>Data pemesanan yang tersimpan di database wisata Bromo.</p>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="notice" role="status">Pemesanan berhasil disimpan.</p>
    <?php elseif (isset($_GET['updated'])): ?>
        <p class="notice" role="status">Perubahan pemesanan berhasil disimpan.</p>
    <?php elseif (isset($_GET['deleted'])): ?>
        <p class="notice" role="status">Pemesanan berhasil dihapus.</p>
    <?php endif; ?>

    <section class="app-panel">
        <?php if (!$orders): ?>
            <div class="empty-state">
                <h2>Belum ada pesanan</h2>
                <p>Pemesanan yang dibuat akan muncul di halaman ini.</p>
                <a class="primary-button" href="index.php#paket">Pilih Paket Wisata</a>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table class="orders-table">
                    <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Nama pemesan</th>
                        <th>Nomor telepon</th>
                        <th>Paket wisata</th>
                        <th>Lama perjalanan</th>
                        <th>Jumlah peserta</th>
                        <th>Pelayanan</th>
                        <th>Harga paket</th>
                        <th>Jumlah tagihan</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $index => $order): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($order['nama_pemesan']) ?></td>
                            <td><?= e($order['nomor_telepon']) ?></td>
                            <td><?= e($order['nama_paket']) ?></td>
                            <td><?= (int) $order['waktu_perjalanan'] ?> hari</td>
                            <td><?= (int) $order['jumlah_peserta'] ?> orang</td>
                            <td>
                                <?php
                                $selectedServices = [];
                                foreach ($serviceNames as $field => $label) {
                                    if ((int) $order[$field] === 1) {
                                        $selectedServices[] = $label;
                                    }
                                }
                                echo e(implode(', ', $selectedServices));
                                ?>
                            </td>
                            <td><?= e(rupiah($order['harga_paket'])) ?></td>
                            <td class="total-cell"><?= e(rupiah($order['jumlah_tagihan'])) ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="small-button" href="edit_pesanan.php?id=<?= (int) $order['id_pemesanan'] ?>">Edit</a>
                                    <a class="small-button danger-button" href="hapus_pemesanan.php?id=<?= (int) $order['id_pemesanan'] ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
