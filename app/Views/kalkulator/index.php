<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="section-title h3 mb-1">Kalkulator Sewa</h2>
                    <p class="text-muted mb-0">Hitung estimasi biaya rental sebelum transaksi.</p>
                </div>
                <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary">Beranda</a>
            </div>

            <?php if (! empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="<?= site_url('kalkulator-sewa/hitung') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="id_mobil" class="form-label fw-semibold">Pilih Mobil</label>
                            <select name="id_mobil" id="id_mobil" class="form-select" required>
                                <option value="">Pilih mobil tersedia</option>
                                <?php foreach ($mobil as $item): ?>
                                    <option
                                        value="<?= esc($item['id_mobil']) ?>"
                                        <?= old('id_mobil') == $item['id_mobil'] ? 'selected' : '' ?>
                                    >
                                        <?= esc($item['nama_mobil']) ?>,
                                        <?= esc($item['no_polisi']) ?>,
                                        Rp<?= number_format((float) $item['harga_sewa'], 0, ',', '.') ?>/hari
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_mulai" class="form-label fw-semibold">Tanggal Mulai</label>
                                <input
                                    type="date"
                                    name="tanggal_mulai"
                                    id="tanggal_mulai"
                                    class="form-control"
                                    value="<?= esc(old('tanggal_mulai', date('Y-m-d'))) ?>"
                                    required
                                >
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Selesai</label>
                                <input
                                    type="date"
                                    name="tanggal_selesai"
                                    id="tanggal_selesai"
                                    class="form-control"
                                    value="<?= esc(old('tanggal_selesai', date('Y-m-d'))) ?>"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="pakai_sopir"
                                        value="1"
                                        id="pakai_sopir"
                                        <?= old('pakai_sopir') === '1' ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="pakai_sopir">
                                        Tambah sopir, Rp150.000/hari
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="asuransi"
                                        value="1"
                                        id="asuransi"
                                        <?= old('asuransi') === '1' ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="asuransi">
                                        Asuransi, Rp50.000/hari
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="diskon" class="form-label fw-semibold">Diskon, maksimal 30%</label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    name="diskon"
                                    id="diskon"
                                    class="form-control"
                                    min="0"
                                    max="30"
                                    step="0.5"
                                    value="<?= esc(old('diskon', '0')) ?>"
                                >
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand px-4">
                            Hitung Estimasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-4">Hasil Perhitungan</h3>

                    <?php if ($result === null): ?>
                        <div class="text-center text-muted py-5">
                            Isi formulir untuk melihat estimasi biaya rental.
                        </div>
                    <?php else: ?>
                        <div class="mb-4">
                            <div class="fw-bold fs-5"><?= esc($result['mobil']['nama_mobil']) ?></div>
                            <div class="text-muted">
                                <?= esc($result['mobil']['no_polisi']) ?> ·
                                <?= esc($result['tanggal_mulai']) ?> sampai <?= esc($result['tanggal_selesai']) ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Sewa <?= esc($result['jumlah_hari']) ?> hari</span>
                            <strong>Rp<?= number_format($result['biaya_mobil'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Biaya sopir</span>
                            <strong>Rp<?= number_format($result['biaya_sopir'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Asuransi</span>
                            <strong>Rp<?= number_format($result['biaya_asuransi'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Subtotal</span>
                            <strong>Rp<?= number_format($result['subtotal'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom text-success">
                            <span>Diskon <?= esc($result['diskon_persen']) ?>%</span>
                            <strong>-Rp<?= number_format($result['nilai_diskon'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-4">
                            <span class="fw-bold fs-5">Total Estimasi</span>
                            <span class="price-tag fs-4">
                                Rp<?= number_format($result['total'], 0, ',', '.') ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
