<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="section-title h3 mb-1">Import Data Mobil</h2>
                    <p class="text-muted mb-0">Tambahkan banyak data mobil sekaligus melalui file CSV.</p>
                </div>
                <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php $failedRows = session()->getFlashdata('failed_rows'); ?>
            <?php if (is_array($failedRows) && $failedRows !== []): ?>
                <div class="alert alert-warning">
                    <strong>Baris yang dilewati:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($failedRows as $failedRow): ?>
                            <li><?= esc($failedRow) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold">Format file</h3>
                    <p class="text-muted">
                        Gunakan urutan kolom berikut. Jangan mengubah nama header.
                    </p>
                    <code>no_polisi,nama_mobil,merk,tahun,harga_sewa,status</code>

                    <div class="mt-3">
                        <a href="<?= site_url('mobil/import/template') ?>" class="btn btn-outline-brand">
                            Unduh Template CSV
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="<?= site_url('mobil/import/process') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="file_csv" class="form-label fw-semibold">Pilih File CSV</label>
                            <input
                                type="file"
                                name="file_csv"
                                id="file_csv"
                                class="form-control"
                                accept=".csv,.txt,text/csv"
                                required
                            >
                            <div class="form-text">Maksimal 2 MB. Status hanya Tersedia atau Disewa.</div>
                        </div>

                        <button type="submit" class="btn btn-brand px-4">
                            Import Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
