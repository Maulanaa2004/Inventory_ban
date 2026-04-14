<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-pencil-square me-2"></i> Edit Stok Ban
    </h2>
    <a href="<?= site_url('stok-ban') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('stok-ban/update/' . $stok['id_stok']) ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nomor Seri Ban <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_seri" class="form-control" value="<?= $stok['nomor_seri'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Ban <span class="text-danger">*</span></label>
                        <select name="id_jenis" class="form-control" required>
                            <option value="">-- Pilih Jenis Ban --</option>
                            <?php foreach ($jenis as $j): ?>
                                <option value="<?= $j['id_jenis'] ?>" <?= $j['id_jenis'] == $stok['id_jenis'] ? 'selected' : '' ?>>
                                    <?= $j['nama_jenis'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Merk Ban <span class="text-danger">*</span></label>
                        <select name="id_merk" class="form-control" required>
                            <option value="">-- Pilih Merk Ban --</option>
                            <?php foreach ($merk as $m): ?>
                                <option value="<?= $m['id_merk'] ?>" <?= $m['id_merk'] == $stok['id_merk'] ? 'selected' : '' ?>>
                                    <?= $m['nama_merk'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Ukuran Ban <span class="text-danger">*</span></label>
                        <select name="id_ukuran" class="form-control" required>
                            <option value="">-- Pilih Ukuran Ban --</option>
                            <?php foreach ($ukuran as $u): ?>
                                <option value="<?= $u['id_ukuran'] ?>" <?= $u['id_ukuran'] == $stok['id_ukuran'] ? 'selected' : '' ?>>
                                    <?= $u['nama_ukuran'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                        <select name="kondisi" class="form-control" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baru" <?= $stok['kondisi'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="Refurbish" <?= $stok['kondisi'] == 'Refurbish' ? 'selected' : '' ?>>Refurbish</option>
                            <option value="Rusak" <?= $stok['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                        <select name="kondisi" class="form-control" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baru" <?= $stok['kondisi'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="Refurbish" <?= $stok['kondisi'] == 'Refurbish' ? 'selected' : '' ?>>Refurbish</option>
                            <option value="Rusak" <?= $stok['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="<?= $stok['tanggal_masuk'] ?>" required>
                    </div>

                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="<?= site_url('stok-ban') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
