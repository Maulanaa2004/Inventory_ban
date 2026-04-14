<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="mb-0">
            <i class="bi bi-plus-circle"></i> Tambah Jenis Ban
        </h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Input Data Jenis Ban</h5>
            </div>
            <div class="card-body">
                <form action="<?= site_url('jenisban/simpan') ?>" method="post">
                    <div class="mb-3">
                        <label for="nama_jenis" class="form-label">Nama Jenis Ban</label>
                        <input type="text" 
                               class="form-control" 
                               id="nama_jenis"
                               name="nama_jenis" 
                               placeholder="Contoh: Radial, Bias, Tubeless, dll" 
                               required
                               autocomplete="off">
                        <small class="form-text text-muted">Masukkan nama jenis ban dengan jelas</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= site_url('jenisban') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>