<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="section-title h3 mb-1">Kelola Data Mobil</h2>
            <p class="text-muted mb-0">Cari, filter, urutkan, tambah, ubah, dan hapus data armada.</p>
        </div>
        <a href="<?= site_url('mobil/create') ?>" class="btn btn-brand">+ Tambah Mobil</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= site_url('mobil') ?>" method="get" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kata Kunci</label>
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control" placeholder="No. polisi / nama / merk">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="Tersedia" <?= ($status ?? '') === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Disewa" <?= ($status ?? '') === 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="terbaru" <?= ($sort ?? '') === 'terbaru' ? 'selected' : '' ?>>Data terbaru</option>
                        <option value="harga_asc" <?= ($sort ?? '') === 'harga_asc' ? 'selected' : '' ?>>Harga termurah</option>
                        <option value="harga_desc" <?= ($sort ?? '') === 'harga_desc' ? 'selected' : '' ?>>Harga termahal</option>
                        <option value="nama_asc" <?= ($sort ?? '') === 'nama_asc' ? 'selected' : '' ?>>Nama A-Z</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Per Halaman</label>
                    <select name="per_page" class="form-select">
                        <?php foreach ([5, 10, 20] as $jumlah): ?>
                            <option value="<?= $jumlah ?>" <?= (int) ($perPage ?? 5) === $jumlah ? 'selected' : '' ?>><?= $jumlah ?> data</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2 mt-3">
                    <button class="btn btn-outline-brand" type="submit">Terapkan Filter</button>
                    <?php if (! empty($keyword) || ! empty($status) || ($sort ?? 'terbaru') !== 'terbaru' || (int) ($perPage ?? 5) !== 5): ?>
                        <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-admin mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>No. Polisi</th>
                        <th>Nama Mobil</th>
                        <th>Merk</th>
                        <th>Tahun</th>
                        <th>Harga Sewa/Hari</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mobil)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Tidak ada data yang sesuai dengan filter.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = $startNumber ?? 1; ?>
                        <?php foreach ($mobil as $m): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php if (! empty($m['foto'])): ?>
                                        <img src="<?= base_url('uploads/' . $m['foto']) ?>" width="56" height="40" style="object-fit:cover;border-radius:6px" alt="<?= esc($m['nama_mobil']) ?>">
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($m['no_polisi']) ?></td>
                                <td class="fw-semibold"><?= esc($m['nama_mobil']) ?></td>
                                <td><?= esc($m['merk']) ?></td>
                                <td><?= esc($m['tahun']) ?></td>
                                <td>Rp<?= number_format((float) $m['harga_sewa'], 0, ',', '.') ?></td>
                                <td style="min-width:165px;">
                                    <form action="<?= site_url('mobil/status/' . $m['id_mobil']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Ubah status <?= esc($m['nama_mobil']) ?>">
                                            <option value="Tersedia" <?= $m['status'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                            <option value="Disewa" <?= $m['status'] === 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= site_url('mobil/detail/' . $m['id_mobil']) ?>" class="btn btn-sm btn-outline-brand">Detail</a>
                                    <a href="<?= site_url('mobil/edit/' . $m['id_mobil']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="<?= site_url('mobil/delete/' . $m['id_mobil']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data mobil \'<?= esc($m['nama_mobil'], 'js') ?>\'?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
        <div class="text-muted small">
            Total data sesuai filter: <strong><?= $totalMobil ?? 0 ?></strong>
        </div>
        <div>
            <?= $pager->only(['q', 'status', 'sort', 'per_page'])->links('mobil', 'bootstrap_full') ?>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
