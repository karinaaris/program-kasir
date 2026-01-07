<?= $this->extend('layout/default'); ?>

<?= $this->section('title') ?>
<title>Tambah Data Supplier</title>
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success"><i class="fas fa-plus-circle me-1"></i> Tambah Supplier</h2>
        <a href="<?= base_url('/supplier') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <div class="card border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-truck me-2"></i> Form Tambah Supplier Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= base_url('/supplier/store') ?>">
                <?= csrf_field() ?>
                
                <div class="row">
                    <!-- Kode Supplier -->
                    <div class="col-md-6 mb-3">
                        <label for="kode_supplier" class="form-label">
                            <i class="fas fa-barcode me-1"></i> Kode Supplier <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= ($validation->hasError('kode_supplier')) ? 'is-invalid' : '' ?>" 
                               id="kode_supplier" 
                               name="kode_supplier" 
                               value="<?= old('kode_supplier') ?>"
                               placeholder="Contoh: SP-001"
                               required>
                        <div class="form-text">Kode supplier harus unik</div>
                        <?php if($validation->hasError('kode_supplier')): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= $validation->getError('kode_supplier') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Nama Supplier -->
                    <div class="col-md-6 mb-3">
                        <label for="nama_supplier" class="form-label">
                            <i class="fas fa-user me-1"></i> Nama Supplier <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= ($validation->hasError('nama_supplier')) ? 'is-invalid' : '' ?>" 
                               id="nama_supplier" 
                               name="nama_supplier" 
                               value="<?= old('nama_supplier') ?>"
                               placeholder="Nama lengkap supplier"
                               required>
                        <?php if($validation->hasError('nama_supplier')): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= $validation->getError('nama_supplier') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Alamat -->
                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">
                            <i class="fas fa-map-marker-alt me-1"></i> Alamat
                        </label>
                        <textarea class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : '' ?>" 
                                  id="alamat" 
                                  name="alamat" 
                                  rows="3"
                                  placeholder="Alamat lengkap supplier"><?= old('alamat') ?></textarea>
                    </div>
                    
                    <!-- Telepon/No HP -->
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label">
                            <i class="fas fa-phone me-1"></i> No. HP/Telepon
                        </label>
                        <input type="text" 
                               class="form-control <?= ($validation->hasError('telepon')) ? 'is-invalid' : '' ?>" 
                               id="telepon" 
                               name="telepon" 
                               value="<?= old('telepon') ?>"
                               placeholder="Contoh: 081234567890">
                        <?php if($validation->hasError('telepon')): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= $validation->getError('telepon') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Email (Opsional) -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-1"></i> Email (Opsional)
                        </label>
                        <input type="email" 
                               class="form-control <?= ($validation->hasError('email')) ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               value="<?= old('email') ?>"
                               placeholder="email@supplier.com">
                        <?php if($validation->hasError('email')): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= $validation->getError('email') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="alert alert-info mt-3">
                    <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i> Informasi:</h6>
                    <ul class="mb-0">
                        <li>Supplier yang ditambahkan dapat dipilih saat menambah data barang baru</li>
                        <li>Kode supplier akan digunakan untuk menghubungkan dengan data barang dan pembelian</li>
                        <li>Pastikan data yang dimasukkan sudah benar sebelum disimpan</li>
                    </ul>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo me-2"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i> Simpan Supplier
                    </button>
                </div>
            </form>
        </div>
        <div class="card-footer bg-light">
            <small class="text-muted">
                <i class="fas fa-exclamation-triangle me-1"></i> 
                Kolom dengan tanda <span class="text-danger">*</span> wajib diisi
            </small>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>