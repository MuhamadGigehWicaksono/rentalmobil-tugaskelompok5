<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="section-title h3 mb-1">Detail Mobil</h2>
                    <p class="text-muted mb-0">Informasi lengkap armada rental.</p>
                </div>
                <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-5">
                        <?php if (! empty($mobil['foto'])): ?>
                            <img src="<?= base_url('uploads/' . $mobil['foto']) ?>" class="w-100 h-100" style="min-height:340px;object-fit:cover" alt="<?= esc($mobil['nama_mobil']) ?>">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted h-100" style="min-height:340px;">
                                Foto belum tersedia
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                                <div>
                                    <h3 class="fw-bold mb-1"><?= esc($mobil['nama_mobil']) ?></h3>
                                    <p class="text-muted mb-0"><?= esc($mobil['merk']) ?> &middot; <?= esc($mobil['tahun']) ?></p>
                                </div>
                                <span class="badge-status badge-<?= $mobil['status'] === 'Tersedia' ? 'tersedia' : 'disewa' ?>"><?= esc($mobil['status']) ?></span>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="small text-muted">Nomor Polisi</div>
                                        <div class="fw-semibold"><?= esc($mobil['no_polisi']) ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="small text-muted">Harga Sewa</div>
                                        <div class="price-tag">Rp<?= number_format((float) $mobil['harga_sewa'], 0, ',', '.') ?>/hari</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="small text-muted">Dibuat</div>
                                        <div class="fw-semibold"><?= ! empty($mobil['created_at']) ? date('d-m-Y H:i', strtotime($mobil['created_at'])) : '-' ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="small text-muted">Terakhir Diperbarui</div>
                                        <div class="fw-semibold"><?= ! empty($mobil['updated_at']) ? date('d-m-Y H:i', strtotime($mobil['updated_at'])) : '-' ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?= site_url('mobil/edit/' . $mobil['id_mobil']) ?>" class="btn btn-brand">Edit Data</a>
                                <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary">Daftar Mobil</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
