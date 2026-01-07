<?= $this->extend('layout/default'); ?>

<?= $this->section('title') ?>
<title>Tambah Data Barang</title>
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="container-fluid">
    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success"><i class="fas fa-plus-circle me-1"></i> Tambah Barang</h2>
        <a href="<?= base_url('/barang') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <div class="table-container">
        <form method="POST" action="<?= base_url('/barang/store') ?>">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= ($validation->hasError('kode_barang')) ? 'is-invalid' : '' ?>" 
                           id="kode_barang" name="kode_barang" 
                           value="<?= old('kode_barang') ?>"
                           required>
                    <?php if($validation->hasError('kode_barang')): ?>
                        <div class="invalid-feedback">
                            <?= $validation->getError('kode_barang') ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= ($validation->hasError('nama_barang')) ? 'is-invalid' : '' ?>" 
                           id="nama_barang" name="nama_barang" 
                           value="<?= old('nama_barang') ?>"
                           required>
                    <?php if($validation->hasError('nama_barang')): ?>
                        <div class="invalid-feedback">
                            <?= $validation->getError('nama_barang') ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-control <?= ($validation->hasError('kategori')) ? 'is-invalid' : '' ?>" 
                            id="kategori" name="kategori"
                            required>
                        <option value="">Pilih Kategori</option>
                        <option value="Pakaian Muslim" <?= old('kategori') == 'Pakaian Muslim' ? 'selected' : '' ?>>Pakaian Muslim</option>
                        <option value="Pakaian Muslimah" <?= old('kategori') == 'Pakaian Muslimah' ? 'selected' : '' ?>>Pakaian Muslimah</option>
                        <option value="Celana Cowo" <?= old('kategori') == 'Celana Cowo' ? 'selected' : '' ?>>Celana Cowo</option>
                        <option value="Rok Cewe" <?= old('kategori') == 'Rok Cewe' ? 'selected' : '' ?>>Rok Cewe</option>
                        <option value="Pakaian Anak" <?= old('kategori') == 'Pakaian Anak' ? 'selected' : '' ?>>Pakaian Anak</option>
                        <option value="Hijab" <?= old('kategori') == 'Hijab' ? 'selected' : '' ?>>Hijab</option>
                        <option value="Lainnya" <?= old('kategori') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                    <?php if($validation->hasError('kategori')): ?>
                        <div class="invalid-feedback">
                            <?= $validation->getError('kategori') ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tambahkan field supplier setelah kategori -->
<div class="col-md-6 mb-3">
    <label for="kode_supplier" class="form-label">Supplier</label>
    <select class="form-control" id="kode_supplier" name="kode_supplier">
        <option value="">Pilih Supplier</option>
        <?php foreach($supplier as $sup): ?>
            <option value="<?= $sup['kode_supplier'] ?>" <?= old('kode_supplier') == $sup['kode_supplier'] ? 'selected' : '' ?>>
                <?= $sup['kode_supplier'] ?> - <?= $sup['nama_supplier'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
                
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                    <input type="number" class="form-control <?= ($validation->hasError('stok')) ? 'is-invalid' : '' ?>" 
                           id="stok" name="stok" 
                           value="<?= old('stok', 0) ?>" 
                           min="0"
                           required>
                    <?php if($validation->hasError('stok')): ?>
                        <div class="invalid-feedback">
                            <?= $validation->getError('stok') ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="harga_beli" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control <?= ($validation->hasError('harga_beli')) ? 'is-invalid' : '' ?>" 
                               id="harga_beli" name="harga_beli" 
                               value="<?= old('harga_beli') ?>" 
                               min="0"
                               required>
                    </div>
                    <?php if($validation->hasError('harga_beli')): ?>
                        <div class="invalid-feedback d-block">
                            <?= $validation->getError('harga_beli') ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control <?= ($validation->hasError('harga_jual')) ? 'is-invalid' : '' ?>" 
                               id="harga_jual" name="harga_jual" 
                               value="<?= old('harga_jual') ?>" 
                               min="0"
                               required>
                    </div>
                    <?php if($validation->hasError('harga_jual')): ?>
                        <div class="invalid-feedback d-block">
                            <?= $validation->getError('harga_jual') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-4 mt-3">
    <button type="reset" class="btn btn-secondary">
        <i class="fas fa-redo me-2"></i> Reset
    </button>

    <button type="submit" class="btn btn-success">
        <i class="fas fa-save me-2"></i>Simpan
    </button>
</div>


        </form>
    </div>
</div>

<script>
// Validasi harga jual harus lebih besar dari harga beli
document.getElementById('harga_jual').addEventListener('blur', function() {
    const hargaBeli = parseInt(document.getElementById('harga_beli').value);
    const hargaJual = parseInt(this.value);
    
    if (hargaJual <= hargaBeli) {
        this.classList.add('is-invalid');
        const feedback = this.nextElementSibling || document.createElement('div');
        feedback.className = 'invalid-feedback d-block';
        feedback.innerHTML = 'Harga jual harus lebih besar dari harga beli';
        if (!this.nextElementSibling) {
            this.parentElement.appendChild(feedback);
        }
    } else {
        this.classList.remove('is-invalid');
        if (this.nextElementSibling && this.nextElementSibling.className.includes('invalid-feedback')) {
            this.nextElementSibling.remove();
        }
    }
});
</script>

<?= $this->endSection(); ?>