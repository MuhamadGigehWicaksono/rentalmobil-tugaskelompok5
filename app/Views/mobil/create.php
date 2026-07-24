<?= view('templates/header', ['title' => $title]) ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h2 class="section-title h3 mb-4">Tambah Data Mobil</h2>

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
                    <form action="<?= site_url('mobil/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. Polisi</label>
                            <input type="text" name="no_polisi" class="form-control" placeholder="Contoh: H 1234 AB" value="<?= old('no_polisi') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Mobil</label>
                            <input type="text" name="nama_mobil" class="form-control" placeholder="Contoh: Avanza" value="<?= old('nama_mobil') ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Merk</label>
                                <input type="text" name="merk" class="form-control" placeholder="Contoh: Toyota" value="<?= old('merk') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tahun</label>
                                <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2023" value="<?= old('tahun') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Harga Sewa / Hari (Rp)</label>
                                <input type="number" name="harga_sewa" class="form-control" placeholder="Contoh: 350000" value="<?= old('harga_sewa') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Tersedia" <?= old('status') === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                    <option value="Disewa" <?= old('status') === 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label fw-semibold">Foto Mobil (opsional)</label>
                            <input
                                type="file"
                                name="foto"
                                id="foto"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                                data-preview-target="previewFoto"
                                data-error-target="fotoError"
                            >
                            <div id="fotoError" class="text-danger small mt-2 d-none"></div>
                            <div class="form-text">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
                        </div>

                        <div id="previewWrapper" class="mb-4 d-none">
                            <label class="form-label fw-semibold">Preview Foto</label>
                            <div class="border rounded p-2 bg-light text-center">
                                <img
                                    id="previewFoto"
                                    src=""
                                    alt="Preview foto mobil"
                                    class="img-fluid rounded"
                                    style="max-height: 280px; object-fit: contain;"
                                >
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-brand px-4">Simpan</button>
                            <a href="<?= site_url('mobil') ?>" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const input = document.getElementById('foto');
    const preview = document.getElementById('previewFoto');
    const wrapper = document.getElementById('previewWrapper');
    const error = document.getElementById('fotoError');
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    const maxSize = 2 * 1024 * 1024;

    if (!input || !preview || !wrapper || !error) {
        return;
    }

    input.addEventListener('change', () => {
        error.classList.add('d-none');
        error.textContent = '';
        wrapper.classList.add('d-none');
        preview.removeAttribute('src');

        const file = input.files?.[0];
        if (!file) {
            return;
        }

        if (!allowedTypes.includes(file.type)) {
            error.textContent = 'Format gambar harus JPG, PNG, atau WEBP.';
            error.classList.remove('d-none');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            error.textContent = 'Ukuran gambar maksimal 2 MB.';
            error.classList.remove('d-none');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.addEventListener('load', (event) => {
            preview.src = String(event.target?.result ?? '');
            wrapper.classList.remove('d-none');
        });
        reader.readAsDataURL(file);
    });
})();
</script>

<?= view('templates/footer') ?>
