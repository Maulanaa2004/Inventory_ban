<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-plus-circle me-2"></i> Tambah Ban Masuk
    </h2>
    <a href="<?= site_url('banmasuk') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('banmasuk/simpan') ?>" method="post">

            <div class="mb-3">
                <label class="form-label">Jenis Ban</label>
                <select name="id_jenis" class="form-select" required>
                    <option value="">-- Pilih Jenis Ban --</option>
                    <?php foreach ($jenis as $j): ?>
                        <option value="<?= $j['id_jenis'] ?>"><?= $j['nama_jenis'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Merk Ban</label>
                <select name="id_merk" class="form-select" required>
                    <option value="">-- Pilih Merk Ban --</option>
                    <?php foreach ($merk as $m): ?>
                        <option value="<?= $m['id_merk'] ?>"><?= $m['nama_merk'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Ukuran Ban</label>
                <select name="id_ukuran" class="form-select" required>
                    <option value="">-- Pilih Ukuran Ban --</option>
                    <?php foreach ($ukuran as $u): ?>
                        <option value="<?= $u['id_ukuran'] ?>"><?= $u['nama_ukuran'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Seri Ban</label>
                <input type="text" name="no_seri" class="form-control" placeholder="Masukkan nomor seri ban" required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>