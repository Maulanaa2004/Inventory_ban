<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-pencil-square me-2"></i> Edit Driver
    </h2>
    <a href="<?= site_url('driver') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('driver/update/' . $driver['id_driver']) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Driver</label>
                <input type="text" name="nama_driver" class="form-control" value="<?= $driver['nama_driver'] ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>