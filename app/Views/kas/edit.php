<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Edit Transaksi Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Transaksi Kas
                    </h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kas/update/' . $kas['id_kas']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT">
                        
                        <div class="row">
                            <!-- Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= isset($validation) && $validation->hasError('tanggal') ? 'is-invalid' : '' ?>" 
                                    id="tanggal" name="tanggal" value="<?= old('tanggal', $kas['tanggal']) ?>" required>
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
                                    <option value="Masuk" <?= old('jenis', $kas['jenis']) == 'Masuk' ? 'selected' : '' ?>>Kas Masuk</option>
                                    <option value="Keluar" <?= old('jenis', $kas['jenis']) == 'Keluar' ? 'selected' : '' ?>>Kas Keluar</option>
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
                                    id="keterangan" name="keterangan" rows="3" required><?= old('keterangan', $kas['keterangan']) ?></textarea>
                                <?php if(isset($validation) && $validation->hasError('keterangan')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('keterangan') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Jumlah -->
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?= isset($validation) && $validation->hasError('jumlah') ? 'is-invalid' : '' ?>" 
                                        id="jumlah" name="jumlah" value="<?= old('jumlah', $kas['jumlah']) ?>" min="2" step="1" required>
                                </div>
                                <?php if(isset($validation) && $validation->hasError('jumlah')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('jumlah') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="mt-4">
                            <a href="<?= base_url('kas') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>