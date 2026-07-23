<?= view('templates/header', ['title' => $title]) ?>

<section class="hero py-5 mb-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 mb-3">Sewa Mobil Nyaman,<br>Perjalanan Jadi Aman.</h1>
                <p class="text-white-50 mb-4 fs-5">Pilihan armada terlengkap dengan harga sewa harian terbaik. Cocok untuk perjalanan bisnis, keluarga, maupun liburan.</p>
                <form action="<?= site_url('/') ?>" method="get" class="d-flex gap-2" style="max-width: 480px;">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-lg" placeholder="Cari nama mobil / merk...">
                    <button class="btn btn-brand btn-lg px-4" type="submit">Cari</button>
                </form>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div class="row g-3 mt-2">
                    <div class="col-4">
                        <div class="stat-card bg-white p-3">
                            <div class="fs-3 fw-bold" style="color:var(--brand)"><?= $stats['total'] ?></div>
                            <div class="small text-muted">Total Mobil</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-white p-3">
                            <div class="fs-3 fw-bold text-success"><?= $stats['tersedia'] ?></div>
                            <div class="small text-muted">Tersedia</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-white p-3">
                            <div class="fs-3 fw-bold" style="color:var(--brand-dark)"><?= $stats['disewa'] ?></div>
                            <div class="small text-muted">Disewa</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="section-title h4 mb-0">Armada Tersedia</h2>
        <?php if (! empty($keyword)): ?>
            <a href="<?= site_url('/') ?>" class="small text-decoration-none">&times; Hapus pencarian "<?= esc($keyword) ?>"</a>
        <?php endif; ?>
    </div>

    <?php if (empty($mobil)): ?>
        <div class="text-center py-5">
            <p class="text-muted fs-5">Belum ada data mobil<?= ! empty($keyword) ? ' untuk pencarian "' . esc($keyword) . '"' : '' ?>.</p>
            <a href="<?= site_url('mobil/create') ?>" class="btn btn-brand">+ Tambah Mobil Pertama</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($mobil as $m): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card card-mobil">
                        <?php if (! empty($m['foto'])): ?>
                            <img src="<?= base_url('uploads/' . $m['foto']) ?>" class="car-photo" alt="<?= esc($m['nama_mobil']) ?>">
                        <?php else: ?>
                            <div class="car-photo d-flex align-items-center justify-content-center text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-car-front" viewBox="0 0 16 16">
                                    <path d="M4 9a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/>
                                    <path d="M6.5 2c-1 0-1 1-4 1-.5 0-1 .5-1 1v1c0 .333.13.65.36.9L1 6.5V8a2 2 0 0 0-.5 1.5V13a1 1 0 0 0 1 1h.5A1.5 1.5 0 0 0 3.5 15h9A1.5 1.5 0 0 0 14 13.5h.5a1 1 0 0 0 1-1V9.5A2 2 0 0 0 15 8V6.5l-.36-.6A1.5 1.5 0 0 0 15 5V4c0-.5-.5-1-1-1-3 0-3-1-4-1h-3.5Z" opacity=".3"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h5 class="card-title mb-0 fw-bold"><?= esc($m['nama_mobil']) ?></h5>
                            </div>
                            <p class="text-muted small mb-2"><?= esc($m['merk']) ?> &middot; <?= esc($m['tahun']) ?> &middot; <?= esc($m['no_polisi']) ?></p>
                            <span class="badge-status badge-<?= $m['status'] === 'Tersedia' ? 'tersedia' : 'disewa' ?>"><?= esc($m['status']) ?></span>
                            <div class="mt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="price-tag fs-5">Rp<?= number_format((float) $m['harga_sewa'], 0, ',', '.') ?></span>
                                    <span class="text-muted small">/hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= view('templates/footer') ?>
