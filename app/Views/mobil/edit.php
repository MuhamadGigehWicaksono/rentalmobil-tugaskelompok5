<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h2 class="section-title h3 mb-4">Edit Data Mobil</h2>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if (! empty($mobil['foto'])): ?>
                        <img src="<?= base_url('uploads/' . $mobil['foto']) ?>" class="mb-3 rounded" style="width:100%;max-height:220px;object-fit:cover;" alt="">
                    <?php endif; ?>

                    <form action="<?= site_url('mobil/update/' . $mobil['id_mobil']) ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. Polisi</label>
                            <input type="text" name="no_polisi" class="form-control" value="<?= old('no_polisi', $mobil['no_polisi']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Mobil</label>
                            <input type="text" name="nama_mobil" class="form-control" value="<?= old('nama_mobil', $mobil['nama_mobil']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Merk</label>
                                <input type="text" name="merk" class="form-control" value="<?= old('merk', $mobil['merk']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="<?= old('tahun', $mobil['tahun']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Harga Sewa / Hari (Rp)</label>
                                <input type="number" name="harga_sewa" class="form-control" value="<?= old('harga_sewa', $mobil['harga_sewa']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select" required>
                                    <?php $curStatus = old('status', $mobil['status']); ?>
                                    <option value="Tersedia" <?= $curStatus === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                    <option value="Disewa" <?= $curStatus === 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ganti Foto (opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-brand px-4">Update</button>
                            <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
