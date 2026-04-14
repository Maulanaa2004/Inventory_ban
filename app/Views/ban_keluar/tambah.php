<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-plus-circle me-2"></i> Tambah Ban Keluar
    </h2>
    <a href="<?= site_url('ban-keluar') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="<?= site_url('ban-keluar/simpan') ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Stok Ban <span class="text-danger">*</span></label>
                        <select name="id_stok" class="form-control" required>
                            <option value="">-- Pilih Ban --</option>
                            <?php foreach ($stok as $s): ?>
                                <option value="<?= $s['id_stok'] ?>">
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
                                <option value="<?= $d['id_driver'] ?>"><?= $d['nama_driver'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Armada/Kendaraan <span class="text-danger">*</span></label>
                        <select name="id_armada" class="form-control" required>
                            <option value="">-- Pilih Armada --</option>
                            <?php foreach ($armada as $a): ?>
                                <option value="<?= $a['id_armada'] ?>"><?= $a['plat_nomor'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jumlah Yang Diambil <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_keluar" class="form-control" placeholder="Jumlah unit" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Misal: Ganti ban rusak, servis berkala, dll"></textarea>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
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
