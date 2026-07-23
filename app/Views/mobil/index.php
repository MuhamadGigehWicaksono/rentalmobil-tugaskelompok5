<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="section-title h3 mb-1">Kelola Data Mobil</h2>
            <p class="text-muted mb-0">Tambah, ubah, dan hapus data armada rental.</p>
        </div>
        <a href="<?= site_url('mobil/create') ?>" class="btn btn-brand">
            + Tambah Mobil
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= site_url('mobil') ?>" method="get" class="row g-2">
                <div class="col-sm-8 col-md-6">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control" placeholder="Cari no. polisi / nama mobil / merk...">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-brand" type="submit">Cari</button>
                    <?php if (! empty($keyword)): ?>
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
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data mobil.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; ?>
                        <?php foreach ($mobil as $m): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php if (! empty($m['foto'])): ?>
                                        <img src="<?= base_url('uploads/' . $m['foto']) ?>" width="56" height="40" style="object-fit:cover;border-radius:6px" alt="">
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($m['no_polisi']) ?></td>
                                <td class="fw-semibold"><?= esc($m['nama_mobil']) ?></td>
                                <td><?= esc($m['merk']) ?></td>
                                <td><?= esc($m['tahun']) ?></td>
                                <td>Rp<?= number_format((float) $m['harga_sewa'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="badge-status badge-<?= $m['status'] === 'Tersedia' ? 'tersedia' : 'disewa' ?>"><?= esc($m['status']) ?></span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= site_url('mobil/edit/' . $m['id_mobil']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <a href="<?= site_url('mobil/delete/' . $m['id_mobil']) ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus data mobil \'<?= esc($m['nama_mobil'], 'js') ?>\'?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
