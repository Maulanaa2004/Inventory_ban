<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-pencil-square me-2"></i> Edit Armada
    </h2>
    <a href="<?= site_url('armada') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('armada/update/' . $armada['id_armada']) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" value="<?= $armada['plat_nomor'] ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>