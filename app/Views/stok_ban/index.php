<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-stack me-2"></i> Stok Ban
    </h2>
    <a href="<?= site_url('stok-ban/tambah') ?>" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Stok Ban
    </a>
</div>

<div class="card card-custom mb-3">
    <div class="card-body">
        <form method="get" class="d-flex gap-2">
            <div class="flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Cari nomor seri, jenis, merk, atau ukuran..." value="<?= $search ?>">
            </div>
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="<?= site_url('stok-ban') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body">
        <?php if (empty($stok)): ?>
            <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle"></i> Belum ada data stok ban.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Nomor Seri</th>
                            <th>Tanggal Masuk</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($stok as $s): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary"><?= $no ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($s['nomor_seri']) ?></strong>
                            </td>
                            <td><?= date('d-m-Y', strtotime($s['tanggal_masuk'])) ?></td>
                            <td class="text-center">
                                <a href="<?= site_url('stok-ban/edit/' . $s['id_stok']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= site_url('stok-ban/hapus/' . $s['id_stok']) ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus data ini?')">
                                    <i class="bi bi-trash"></i>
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
