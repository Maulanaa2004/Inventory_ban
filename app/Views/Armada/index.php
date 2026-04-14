<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-truck me-2"></i> Data Armada
    </h2>
    <a href="<?= site_url('armada/tambah') ?>" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Armada
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">#</th>
                    <th>Plat Nomor</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($armada as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $a['plat_nomor'] ?></td>
                    <td>
                        <a href="<?= site_url('armada/edit/' . $a['id_armada']) ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a href="<?= site_url('armada/hapus/' . $a['id_armada']) ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin mau hapus data ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($armada)): ?>
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data armada.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>