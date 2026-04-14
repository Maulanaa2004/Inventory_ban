<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-0">
            <i class="bi bi-rulers"></i> Data Ukuran Ban
        </h3>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= site_url('ukuranban/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Ukuran Ban
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="d-flex gap-2">
            <div class="flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Cari ukuran ban..." value="<?= $search ?>">
            </div>
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="<?= site_url('ukuranban') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($ukuran)): ?>
            <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle"></i> Belum ada data ukuran ban. 
                <a href="<?= site_url('ukuranban/tambah') ?>" class="alert-link">Tambah sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Ukuran Ban</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($ukuran as $u): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary"><?= $no ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($u['nama_ukuran']) ?></strong>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('ukuranban/edit/' . $u['id_ukuran']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="<?= site_url('ukuranban/hapus/' . $u['id_ukuran']) ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php $no++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>