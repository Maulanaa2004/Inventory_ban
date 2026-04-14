<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-box-arrow-in-down me-2"></i> Ban Masuk
    </h2>
    <a href="<?= site_url('banmasuk/tambah') ?>" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Ban Masuk
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Jenis Ban</th>
                    <th>Merk Ban</th>
                    <th>Ukuran Ban</th>
                    <th>No Seri</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ban_masuk)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($ban_masuk as $b): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $b['nama_jenis'] ?></td>
                        <td><?= $b['nama_merk'] ?></td>
                        <td><?= $b['nama_ukuran'] ?></td>
                        <td><?= $b['no_seri'] ?></td>
                        <td>
                            <a href="<?= site_url('banmasuk/hapus/' . $b['id_masuk']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin mau hapus data ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data ban masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>