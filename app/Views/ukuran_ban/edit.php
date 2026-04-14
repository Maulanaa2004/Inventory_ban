<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="mb-0">
            <i class="bi bi-pencil-square"></i> Edit Ukuran Ban
        </h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Edit Data Ukuran Ban</h5>
            </div>
            <div class="card-body">
                <form action="<?= site_url('ukuranban/update/' . $ukuran['id_ukuran']) ?>" method="post">
                    <div class="mb-3">
                        <label for="nama_ukuran" class="form-label">Ukuran Ban</label>
                        <input type="text" 
                               class="form-control" 
                               id="nama_ukuran"
                               name="nama_ukuran" 
                               value="<?= htmlspecialchars($ukuran['nama_ukuran']) ?>" 
                               required
                               autocomplete="off">
                        <small class="form-text text-muted">Update ukuran ban</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= site_url('ukuranban') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>