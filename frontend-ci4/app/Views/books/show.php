<?= view('layout/header', ['title' => $title]) ?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-info text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-book-open"></i> <?= esc($title) ?></h4>
                    <span class="badge bg-light text-dark">ID: #<?= $book['id'] ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Judul Buku -->
                    <div class="col-md-12 mb-4">
                        <h3 class="text-primary border-bottom pb-2">
                            <i class="fas fa-book-reader"></i> <?= esc($book['judul']) ?>
                        </h3>
                    </div>

                    <!-- Informasi Utama -->
                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-user"></i> Pengarang
                            </label>
                            <p class="fw-bold mb-0"><?= esc($book['pengarang']) ?></p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-building"></i> Penerbit
                            </label>
                            <p class="fw-bold mb-0"><?= esc($book['penerbit']) ?></p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-calendar"></i> Tahun Terbit
                            </label>
                            <p class="fw-bold mb-0"><?= esc($book['tahun_terbit']) ?></p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-file-alt"></i> Jumlah Halaman
                            </label>
                            <p class="fw-bold mb-0"><?= esc($book['jumlah_halaman']) ?> halaman</p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-tag"></i> Kategori
                            </label>
                            <p class="mb-0">
                                <span class="badge bg-info fs-6"><?= esc($book['kategori']) ?></span>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-1">
                                <i class="fas fa-barcode"></i> ISBN
                            </label>
                            <p class="fw-bold mb-0 font-monospace"><?= esc($book['isbn']) ?></p>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-12 mb-3">
                        <div class="detail-box p-3 bg-light rounded">
                            <label class="text-muted mb-2">
                                <i class="fas fa-info-circle"></i> Status Ketersediaan
                            </label>
                            <div>
                                <?php if ($book['status'] == 'Tersedia'): ?>
                                    <span class="badge bg-success fs-5 px-3 py-2">
                                        <i class="fas fa-check-circle"></i> Tersedia untuk Dipinjam
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-5 px-3 py-2">
                                        <i class="fas fa-times-circle"></i> Sedang Dipinjam
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="col-md-12">
                        <hr class="my-4">
                        <div class="row text-muted">
                            <div class="col-md-6 mb-2">
                                <small>
                                    <i class="fas fa-clock"></i> Ditambahkan: 
                                    <strong><?= date('d F Y, H:i', strtotime($book['created_at'])) ?> WIB</strong>
                                </small>
                            </div>
                            <div class="col-md-6 mb-2 text-md-end">
                                <small>
                                    <i class="fas fa-sync"></i> Terakhir diupdate: 
                                    <strong><?= date('d F Y, H:i', strtotime($book['updated_at'])) ?> WIB</strong>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="<?= base_url('books') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                    <a href="<?= base_url('books/edit/' . $book['id']) ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Buku
                    </a>
                    <button onclick="return confirmDelete(<?= $book['id'] ?>)" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus Buku
                    </button>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="alert alert-light mt-3 border">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-database text-primary"></i> 
                    <small class="text-muted">Data disimpan di database Laravel</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <i class="fas fa-server text-success"></i> 
                    <small class="text-muted">Diakses melalui REST API</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-box {
        transition: all 0.3s ease;
    }
    .detail-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .font-monospace {
        font-family: 'Courier New', monospace;
    }
</style>

<?= view('layout/footer') ?>