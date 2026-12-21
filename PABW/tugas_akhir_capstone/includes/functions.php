<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrfToken($token)
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function requirePostRequest()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Metode permintaan tidak diizinkan.');
    }
}

function formValue(array $values, $key)
{
    return isset($values[$key]) && is_scalar($values[$key])
        ? (string) $values[$key]
        : '';
}

function servicePrices()
{
    return [
        'penginapan' => 1000000,
        'transportasi' => 1200000,
        'makanan' => 500000,
    ];
}

function packageServiceBundles()
{
    return [
        1 => ['transportasi'],
        2 => ['transportasi', 'makanan'],
        3 => ['penginapan', 'transportasi', 'makanan'],
    ];
}

function packagePrice($packageId)
{
    $bundles = packageServiceBundles();
    if (!isset($bundles[$packageId])) {
        throw new InvalidArgumentException('Paket wisata tidak memiliki rincian harga.');
    }

    $prices = servicePrices();
    $total = 0;
    foreach ($bundles[$packageId] as $service) {
        $total += $prices[$service];
    }

    return $total;
}

function rupiah($amount)
{
    return 'Rp' . number_format((int) $amount, 0, ',', '.');
}

function validateOrder(array $input, PDO $pdo)
{
    $errors = [];
    $name = trim(formValue($input, 'nama_pemesan'));
    $phone = trim(formValue($input, 'nomor_telepon'));
    $packageId = filter_var(formValue($input, 'id_paket'), FILTER_VALIDATE_INT);
    $days = filter_var(formValue($input, 'waktu_perjalanan'), FILTER_VALIDATE_INT);
    $participants = filter_var(formValue($input, 'jumlah_peserta'), FILTER_VALIDATE_INT);
    $prices = servicePrices();
    $services = [];
    $package = false;
    $nameLength = preg_match_all('/./us', $name, $nameCharacters);

    if ($name === '' || $nameLength === false || $nameLength > 100) {
        $errors['nama_pemesan'] = 'Nama pemesan wajib diisi dan maksimal 100 karakter.';
    }

    if ($phone === '' || !preg_match('/^[0-9]{8,15}$/', $phone)) {
        $errors['nomor_telepon'] = 'Nomor telepon wajib diisi dengan 8 sampai 15 digit.';
    }

    if ($packageId === false || $packageId < 1) {
        $errors['id_paket'] = 'Silakan pilih paket wisata.';
    } else {
        $statement = $pdo->prepare('SELECT id_paket, nama_paket FROM paket_wisata WHERE id_paket = ?');
        $statement->execute([$packageId]);
        $package = $statement->fetch();
        if (!$package) {
            $errors['id_paket'] = 'Paket wisata yang dipilih tidak tersedia.';
        }
    }

    if ($days === false || $days < 1) {
        $errors['waktu_perjalanan'] = 'Waktu perjalanan harus lebih dari nol hari.';
    }

    if ($participants === false || $participants < 1) {
        $errors['jumlah_peserta'] = 'Jumlah peserta harus lebih dari nol orang.';
    }

    $serviceTotal = 0;
    foreach ($prices as $service => $price) {
        $services[$service] = formValue($input, $service) === '1';
        if ($services[$service]) {
            $serviceTotal += $price;
        }
    }

    if ($serviceTotal === 0) {
        $errors['layanan'] = 'Pilih minimal satu pelayanan paket perjalanan.';
    }

    $bill = 0;
    if ($days !== false && $days > 0 && $participants !== false && $participants > 0 && $serviceTotal > 0) {
        if ($days > intdiv(PHP_INT_MAX, $participants)) {
            $errors['jumlah_tagihan'] = 'Jumlah tagihan melebihi batas yang dapat dihitung.';
        } else {
            $quantity = $days * $participants;
            if ($serviceTotal > intdiv(PHP_INT_MAX, $quantity)) {
                $errors['jumlah_tagihan'] = 'Jumlah tagihan melebihi batas yang dapat dihitung.';
            } else {
                $bill = $quantity * $serviceTotal;
            }
        }
    }

    return [
        'errors' => $errors,
        'data' => [
            'id_paket' => $packageId === false ? 0 : $packageId,
            'nama_pemesan' => $name,
            'nomor_telepon' => $phone,
            'waktu_perjalanan' => $days === false ? 0 : $days,
            'jumlah_peserta' => $participants === false ? 0 : $participants,
            'penginapan' => (int) $services['penginapan'],
            'transportasi' => (int) $services['transportasi'],
            'makanan' => (int) $services['makanan'],
            'harga_paket' => $serviceTotal,
            'jumlah_tagihan' => $bill,
        ],
    ];
}

function renderOrderForm(array $packages, array $order, array $errors, $action, $submitLabel)
{
    $prices = servicePrices();
    ?>
    <?php if ($errors): ?>
        <div class="form-errors" role="alert" tabindex="-1">
            <strong>Periksa kembali beberapa data berikut:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="booking-form" action="<?= e($action) ?>" method="post" data-booking-form>
        <?= csrfField() ?>
        <div class="booking-layout">
            <div class="booking-fields">
                <section class="booking-section">
                    <p class="eyebrow">01 / Data pemesan</p>
                    <h2>Siapa yang ikut?</h2>
                    <div class="form-grid">
                        <label class="field-group">
                            Nama pemesan
                            <input id="form-name" type="text" name="nama_pemesan" maxlength="100" autocomplete="name"
                                   value="<?= e(formValue($order, 'nama_pemesan')) ?>" required
                                   aria-invalid="<?= isset($errors['nama_pemesan']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['nama_pemesan']) ? 'aria-describedby="error-name"' : '' ?>>
                            <?php if (isset($errors['nama_pemesan'])): ?>
                                <span class="field-error" id="error-name"><?= e($errors['nama_pemesan']) ?></span>
                            <?php endif; ?>
                        </label>
                        <label class="field-group">
                            Nomor telepon
                            <input id="form-phone" type="tel" name="nomor_telepon" minlength="8" maxlength="15"
                                   autocomplete="tel" inputmode="numeric" pattern="[0-9]{8,15}"
                                   value="<?= e(formValue($order, 'nomor_telepon')) ?>" required
                                   aria-invalid="<?= isset($errors['nomor_telepon']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['nomor_telepon']) ? 'aria-describedby="error-phone"' : '' ?>>
                            <?php if (isset($errors['nomor_telepon'])): ?>
                                <span class="field-error" id="error-phone"><?= e($errors['nomor_telepon']) ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                </section>

                <section class="booking-section">
                    <p class="eyebrow">02 / Rencana perjalanan</p>
                    <h2>Tentukan perjalananmu.</h2>
                    <div class="form-grid">
                        <label class="field-group">
                            <span class="field-label">Paket wisata</span>
                            <select id="form-package" name="id_paket" required
                                    aria-invalid="<?= isset($errors['id_paket']) ? 'true' : 'false' ?>"
                                    <?= isset($errors['id_paket']) ? 'aria-describedby="error-package"' : '' ?>>
                                <option value="">Pilih paket wisata</option>
                                <?php foreach ($packages as $package): ?>
                                    <option value="<?= (int) $package['id_paket'] ?>"
                                        <?= formValue($order, 'id_paket') === (string) $package['id_paket'] ? 'selected' : '' ?>>
                                        <?= e($package['nama_paket']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['id_paket'])): ?>
                                <span class="field-error" id="error-package"><?= e($errors['id_paket']) ?></span>
                            <?php endif; ?>
                        </label>
                        <label class="field-group">
                            <span class="field-label">Waktu perjalanan&nbsp;<span class="field-unit">(hari)</span></span>
                            <input id="form-days" type="number" name="waktu_perjalanan" min="1" step="1"
                                   value="<?= e(formValue($order, 'waktu_perjalanan')) ?>" required
                                   aria-invalid="<?= isset($errors['waktu_perjalanan']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['waktu_perjalanan']) ? 'aria-describedby="error-days"' : '' ?>>
                            <?php if (isset($errors['waktu_perjalanan'])): ?>
                                <span class="field-error" id="error-days"><?= e($errors['waktu_perjalanan']) ?></span>
                            <?php endif; ?>
                        </label>
                        <label class="field-group">
                            <span class="field-label">Jumlah peserta&nbsp;<span class="field-unit">(orang)</span></span>
                            <input id="form-participants" type="number" name="jumlah_peserta" min="1" step="1"
                                   value="<?= e(formValue($order, 'jumlah_peserta')) ?>" required
                                   aria-invalid="<?= isset($errors['jumlah_peserta']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['jumlah_peserta']) ? 'aria-describedby="error-participants"' : '' ?>>
                            <?php if (isset($errors['jumlah_peserta'])): ?>
                                <span class="field-error" id="error-participants"><?= e($errors['jumlah_peserta']) ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                </section>

                <section class="booking-section">
                    <p class="eyebrow">03 / Layanan perjalanan</p>
                    <h2>Pilih yang kamu perlukan.</h2>
                    <fieldset class="service-options">
                        <legend>Pelayanan paket <span>— pilih minimal satu</span></legend>
                        <?php foreach ($prices as $service => $price): ?>
                            <label class="service-option">
                                <input type="checkbox" name="<?= e($service) ?>" value="1"
                                       data-service-price="<?= (int) $price ?>"
                                       <?= formValue($order, $service) === '1' ? 'checked' : '' ?>>
                                <span class="service-checkbox" aria-hidden="true"></span>
                                <span class="service-name"><?= e(ucfirst($service)) ?></span>
                                <strong><?= e(rupiah($price)) ?></strong>
                            </label>
                        <?php endforeach; ?>
                        <?php if (isset($errors['layanan'])): ?>
                            <span class="field-error" id="error-service"><?= e($errors['layanan']) ?></span>
                        <?php endif; ?>
                    </fieldset>
                </section>
            </div>

            <aside class="booking-sidebar">
                <div class="price-summary" aria-live="polite" aria-atomic="true">
                    <p class="summary-label">Ringkasan biaya</p>
                    <p class="summary-line">Harga paket perjalanan <strong id="calculated-package-price">Rp0</strong></p>
                    <p class="summary-total-label">Total tagihan</p>
                    <strong class="summary-total" id="calculated-total">Rp0</strong>
                    <small>Hari × peserta × harga layanan terpilih.</small>
                    <?php if (isset($errors['jumlah_tagihan'])): ?>
                        <span class="field-error"><?= e($errors['jumlah_tagihan']) ?></span>
                    <?php endif; ?>
                    <div class="form-actions">
                        <button class="primary-button" type="submit"><?= e($submitLabel) ?></button>
                        <a class="secondary-button" href="daftar_pesanan.php">Batal</a>
                    </div>
                </div>
            </aside>
        </div>
    </form>
    <?php
}
