<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-person me-2"></i> Data Driver
    </h2>
    <a href="<?= site_url('driver/tambah') ?>" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Driver
    </a>
</div>

<div class="card card-custom mb-3">
    <div class="card-body">
        <form method="get" class="d-flex gap-2">
            <div class="flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Cari nama driver..." value="<?= $search ?>">
            </div>
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="<?= site_url('driver') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">#</th>
                    <th>Nama Driver</th>
                    <th width="200" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($driver as $d): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_driver'] ?></td>
                    <td class="text-center">
                        <a href="<?= site_url('driver/edit/' . $d['id_driver']) ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a href="<?= site_url('driver/hapus/' . $d['id_driver']) ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin mau hapus data ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($driver)): ?>
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data driver.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>