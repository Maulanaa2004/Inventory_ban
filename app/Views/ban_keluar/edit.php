<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-pencil-square me-2"></i> Edit Ban Keluar
    </h2>
    <a href="<?= site_url('ban-keluar') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('ban-keluar/update/' . $keluar['id_keluar']) ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Stok Ban <span class="text-danger">*</span></label>
                        <select name="id_stok" class="form-control" required>
                            <option value="">-- Pilih Ban --</option>
                            <?php foreach ($stok as $s): ?>
                                <option value="<?= $s['id_stok'] ?>" <?= $s['id_stok'] == $keluar['id_stok'] ? 'selected' : '' ?>>
                                    <?= $s['nomor_seri'] ?> (<?= $s['kuantitas'] ?> tersedia)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Driver <span class="text-danger">*</span></label>
                        <select name="id_driver" class="form-control" required>
                            <option value="">-- Pilih Driver --</option>
                            <?php foreach ($driver as $d): ?>
                                <option value="<?= $d['id_driver'] ?>" <?= $d['id_driver'] == $keluar['id_driver'] ? 'selected' : '' ?>>
                                    <?= $d['nama_driver'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Armada/Kendaraan <span class="text-danger">*</span></label>
                        <select name="id_armada" class="form-control" required>
                            <option value="">-- Pilih Armada --</option>
                            <?php foreach ($armada as $a): ?>
                                <option value="<?= $a['id_armada'] ?>" <?= $a['id_armada'] == $keluar['id_armada'] ? 'selected' : '' ?>>
                                    <?= $a['plat_nomor'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jumlah Yang Diambil <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_keluar" class="form-control" value="<?= $keluar['jumlah_keluar'] ?>" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="<?= $keluar['tanggal_keluar'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"><?= $keluar['keterangan'] ?></textarea>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="<?= site_url('ban-keluar') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
