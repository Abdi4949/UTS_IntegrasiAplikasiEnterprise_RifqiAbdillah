<?= view('layout/header', ['title' => $title]) ?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-book"></i> <?= esc($title) ?></h4>
                    <a href="<?= base_url('books/create') ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($books)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Belum ada data buku di perpustakaan. 
                        <a href="<?= base_url('books/create') ?>" class="alert-link">Tambahkan buku baru</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Judul</th>
                                    <th width="15%">Pengarang</th>
                                    <th width="12%">Penerbit</th>
                                    <th width="8%" class="text-center">Tahun</th>
                                    <th width="10%" class="text-center">Kategori</th>
                                    <th width="12%">ISBN</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="13%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($books as $book): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><strong><?= esc($book['judul']) ?></strong></td>
                                    <td><?= esc($book['pengarang']) ?></td>
                                    <td><?= esc($book['penerbit']) ?></td>
                                    <td class="text-center"><?= esc($book['tahun_terbit']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?= esc($book['kategori']) ?></span>
                                    </td>
                                    <td><small class="text-muted"><?= esc($book['isbn']) ?></small></td>
                                    <td class="text-center">
                                        <?php if ($book['status'] == 'Tersedia'): ?>
                                            <span class="badge badge-status bg-success">
                                                <i class="fas fa-check-circle"></i> Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-status bg-danger">
                                                <i class="fas fa-times-circle"></i> Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('books/show/' . $book['id']) ?>" 
                                               class="btn btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('books/edit/' . $book['id']) ?>" 
                                               class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="return confirmDelete(<?= $book['id'] ?>)" 
                                                    class="btn btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 px-3">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="text-muted mb-0">
                                    <i class="fas fa-database"></i> Total: <strong><?= count($books) ?></strong> buku
                                </p>
                            </div>
                            <div class="col-md-6 text-end">
                                <p class="text-muted mb-0">
                                    <i class="fas fa-server"></i> Data dari Laravel API
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>