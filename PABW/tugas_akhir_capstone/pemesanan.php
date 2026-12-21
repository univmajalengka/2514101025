<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Form Pemesanan';
$packages = $pdo->query('SELECT id_paket, nama_paket, deskripsi FROM paket_wisata ORDER BY id_paket')
    ->fetchAll();
$selectedPackageId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$packageServiceBundles = packageServiceBundles();
$order = [
    'id_paket' => $selectedPackageId && $selectedPackageId > 0 ? (string) $selectedPackageId : '',
    'nama_pemesan' => '',
    'nomor_telepon' => '',
    'waktu_perjalanan' => '',
    'jumlah_peserta' => '',
    'penginapan' => '0',
    'transportasi' => '0',
    'makanan' => '0',
];
if (isset($packageServiceBundles[$selectedPackageId])) {
    foreach (array_keys(servicePrices()) as $service) {
        $order[$service] = in_array($service, $packageServiceBundles[$selectedPackageId], true) ? '1' : '0';
    }
}
$errors = [];

require __DIR__ . '/includes/header.php';
?>
<main class="app-page">
    <div class="page-heading">
        <p class="eyebrow">Rencanakan petualanganmu</p>
        <h1>Form Pemesanan</h1>
        <p>Lengkapi data perjalanan. Total biaya akan dihitung otomatis berdasarkan layanan yang dipilih.</p>
    </div>
    <section class="app-panel">
        <?php renderOrderForm($packages, $order, $errors, 'simpan_pemesanan.php', 'Simpan Pemesanan'); ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
