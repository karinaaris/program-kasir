<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Tambah Transaksi Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Transaksi Kas
                    </h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kas/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <!-- Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= isset($validation) && $validation->hasError('tanggal') ? 'is-invalid' : '' ?>" 
                                    id="tanggal" name="tanggal" value="<?= old('tanggal', date('Y-m-d')) ?>" required>
                                <?php if(isset($validation) && $validation->hasError('tanggal')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('tanggal') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Jenis -->
                            <div class="col-md-6 mb-3">
                                <label for="jenis" class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($validation) && $validation->hasError('jenis') ? 'is-invalid' : '' ?>" 
                                    id="jenis" name="jenis" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="Masuk" <?= old('jenis') == 'Masuk' ? 'selected' : '' ?>>Kas Masuk</option>
                                    <option value="Keluar" <?= old('jenis') == 'Keluar' ? 'selected' : '' ?>>Kas Keluar</option>
                                </select>
                                <?php if(isset($validation) && $validation->hasError('jenis')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('jenis') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-md-12 mb-3">
                                <label for="keterangan" class="form-label">Keterangan <span class="text-danger">*</span></label>
                                <textarea class="form-control <?= isset($validation) && $validation->hasError('keterangan') ? 'is-invalid' : '' ?>" 
                                    id="keterangan" name="keterangan" rows="3" required><?= old('keterangan') ?></textarea>
                                <?php if(isset($validation) && $validation->hasError('keterangan')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('keterangan') ?>
                                    </div>
                                <?php endif; ?>
                                <small class="text-muted">Contoh: Penjualan barang, Pembelian alat, Bayar listrik, dll.</small>
                            </div>

                            <!-- Jumlah -->
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?= isset($validation) && $validation->hasError('jumlah') ? 'is-invalid' : '' ?>" 
                                        id="jumlah" name="jumlah" value="<?= old('jumlah') ?>" min="2" step="2" required>
                                </div>
                                <?php if(isset($validation) && $validation->hasError('jumlah')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('jumlah') ?>
                                    </div>
                                <?php endif; ?>
                                <small class="text-muted">Minimal Rp 1</small>
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="mt-4">
                            <a href="<?= base_url('kas') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>