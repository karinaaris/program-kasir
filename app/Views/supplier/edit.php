<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Edit Data Supplier</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning"><i class="fas fa-edit me-2"></i> Edit Supplier</h2>
        <a href="<?= base_url('/supplier') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <div class="card border-warning">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0"><i class="fas fa-truck me-2"></i> Form Edit Supplier</h5>
        </div>
        <div class="card-body">
            <!-- Informasi Supplier -->
            <div class="alert alert-info mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="fas fa-barcode me-2"></i> Kode Supplier:</strong><br>
                        <span class="badge bg-primary"><?= $supplier['kode_supplier'] ?></span>
                    </div>
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar me-2"></i> Dibuat:</strong><br>
                        <?= date('d/m/Y H:i', strtotime($supplier['created_at'])) ?>
                    </div>
                    <div class="col-md-4">
                        <strong><i class="fas fa-history me-2"></i> Terakhir Update:</strong><br>
                        <?= date('d/m/Y H:i', strtotime($supplier['updated_at'])) ?>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="<?= base_url('/supplier/update/' . $supplier['id_supplier']) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                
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
                               value="<?= old('kode_supplier', $supplier['kode_supplier']) ?>"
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
                               value="<?= old('nama_supplier', $supplier['nama_supplier']) ?>"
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
                        <textarea class="form-control" 
                                  id="alamat" 
                                  name="alamat" 
                                  rows="3"
                                  placeholder="Alamat lengkap supplier"><?= old('alamat', $supplier['alamat']) ?></textarea>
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
                               value="<?= old('telepon', $supplier['telepon']) ?>"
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
                               value="<?= old('email', $supplier['email'] ?? '') ?>"
                               placeholder="email@supplier.com">
                        <?php if($validation->hasError('email')): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= $validation->getError('email') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Data Terkait (Barang dan Pembelian) -->
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-link me-2"></i> Data Terkait Supplier Ini</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-box me-2"></i> Barang dari Supplier Ini:</h6>
                                <?php if(isset($supplier['barang']) && !empty($supplier['barang'])): ?>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach($supplier['barang'] as $barang): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <?= $barang['nama_barang'] ?>
                                                <span class="badge bg-info"><?= $barang['kategori'] ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Belum ada barang dari supplier ini
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-shopping-cart me-2"></i> Pembelian dari Supplier Ini:</h6>
                                <?php if(isset($supplier['pembelian']) && !empty($supplier['pembelian'])): ?>
                                    <ul class="list-group list-group-flush">
                                        <?php 
                                            $totalPembelian = 0;
                                            foreach($supplier['pembelian'] as $beli):
                                                $totalPembelian += $beli['total'];
                                        ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <?= date('d/m/Y', strtotime($beli['tanggal'])) ?>
                                                <span class="badge bg-success">Rp <?= number_format($beli['total'], 0, ',', '.') ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                                            Total Pembelian
                                            <span class="badge bg-primary">Rp <?= number_format($totalPembelian, 0, ',', '.') ?></span>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Belum ada pembelian dari supplier ini
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <a href="<?= base_url('/supplier') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i> Batal
                    </a>
                    <button type="reset" class="btn btn-outline-warning">
                        <i class="fas fa-redo me-2"></i> Reset Form
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i> Update Supplier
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