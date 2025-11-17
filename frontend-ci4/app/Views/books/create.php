<?= view('layout/header', ['title' => $title]) ?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> <?= esc($title) ?></h4>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-triangle"></i> Error Validasi:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('books/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="judul" class="form-label">
                                <i class="fas fa-book"></i> Judul Buku <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="judul" name="judul" 
                                   value="<?= old('judul') ?>" placeholder="Masukkan judul buku" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="pengarang" class="form-label">
                                <i class="fas fa-user"></i> Pengarang <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="pengarang" name="pengarang" 
                                   value="<?= old('pengarang') ?>" placeholder="Nama pengarang" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="penerbit" class="form-label">
                                <i class="fas fa-building"></i> Penerbit <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="penerbit" name="penerbit" 
                                   value="<?= old('penerbit') ?>" placeholder="Nama penerbit" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tahun_terbit" class="form-label">
                                <i class="fas fa-calendar"></i> Tahun Terbit <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" 
                                   value="<?= old('tahun_terbit') ?>" min="1900" max="<?= date('Y') ?>" 
                                   placeholder="<?= date('Y') ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="jumlah_halaman" class="form-label">
                                <i class="fas fa-file-alt"></i> Jumlah Halaman <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="jumlah_halaman" name="jumlah_halaman" 
                                   value="<?= old('jumlah_halaman') ?>" min="1" placeholder="Contoh: 250" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">
                                <i class="fas fa-tag"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Fiksi" <?= old('kategori') == 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                                <option value="Non-Fiksi" <?= old('kategori') == 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                                <option value="Komik" <?= old('kategori') == 'Komik' ? 'selected' : '' ?>>Komik</option>
                                <option value="Biografi" <?= old('kategori') == 'Biografi' ? 'selected' : '' ?>>Biografi</option>
                                <option value="Sejarah" <?= old('kategori') == 'Sejarah' ? 'selected' : '' ?>>Sejarah</option>
                                <option value="Teknologi" <?= old('kategori') == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">
                                <i class="fas fa-barcode"></i> ISBN <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?= old('isbn') ?>" placeholder="978-xxx-xxx-xxx-x" required>
                            <small class="text-muted">Format: 978-xxx-xxx-xxx-x</small>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-info-circle"></i> Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Tersedia" <?= old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="Dipinjam" <?= old('status') == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('books') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="reset" class="btn btn-warning">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informasi -->
        <div class="alert alert-info mt-3">
            <i class="fas fa-lightbulb"></i> <strong>Tips:</strong> Pastikan ISBN yang dimasukkan unik dan belum terdaftar di sistem.
        </div>
    </div>
</div>

<?= view('layout/footer') ?>