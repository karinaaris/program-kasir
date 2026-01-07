<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Edit Data Barang</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header dengan Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/barang') ?>">Stok Barang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Barang</li>
        </ol>
    </nav>
    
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
    
    <?php if(isset($errors) && $errors): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-warning"><i class="fas fa-edit me-2"></i> Edit Barang</h2>
            <p class="text-muted mb-0">ID: <?= $barang['id_barang'] ?> | Kode: <?= $barang['kode_barang'] ?></p>
        </div>
        <a href="<?= base_url('/barang') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Barang
        </a>
    </div>
    
    <div class="row">
        <!-- Informasi Barang -->
        <div class="col-lg-4 mb-4">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informasi Barang</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-box fa-2x"></i>
                        </div>
                        <h5 class="mt-3 mb-0"><?= esc($barang['nama_barang']) ?></h5>
                        <span class="badge bg-info"><?= $barang['kode_barang'] ?></span>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Stok Saat Ini</small>
                            <div class="fw-bold h5 
                                <?= $barang['stok'] <= 0 ? 'text-danger' : ($barang['stok'] < 10 ? 'text-warning' : 'text-success') ?>">
                                <?= $barang['stok'] ?> pcs
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">Harga Jual</small>
                            <div class="fw-bold h5 text-success">
                                Rp <?= number_format($barang['harga_jual'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="small text-muted">
                        <div class="mb-1">
                            <i class="fas fa-calendar me-1"></i>
                            Dibuat: <?= date('d/m/Y', strtotime($barang['created_at'])) ?>
                        </div>
                        <div>
                            <i class="fas fa-history me-1"></i>
                            Diupdate: <?= date('d/m/Y H:i', strtotime($barang['updated_at'])) ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card border-warning mt-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i> Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" onclick="window.location.href='<?= base_url('/barang') ?>'" 
                                class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i> Lihat Semua Barang
                        </button>
                        <button type="button" onclick="window.location.href='<?= base_url('/barang/create') ?>'" 
                                class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i> Tambah Barang Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Edit -->
        <div class="col-lg-8">
            <div class="card border-danger">
                <div class="card-header-danger">
                    <h5 class="card-header bg-danger text-white"><i class="fas fa-edit me-2"></i> Form Edit Barang</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('/barang/update/' . $barang['id_barang']) ?>" 
                          id="editForm"> <!--onsubmit="return validateForm()"-->
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_barang" value="<?= $barang['id_barang'] ?>">
                        
                        <div class="row">
                            <!-- Kode Barang -->
                            <div class="col-md-6 mb-3">
                                <label for="kode_barang" class="form-label">
                                    <i class="fas fa-barcode me-1"></i> Kode Barang
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?= ($validation->hasError('kode_barang')) ? 'is-invalid' : '' ?>" 
                                       id="kode_barang" 
                                       name="kode_barang" 
                                       value="<?= old('kode_barang', $barang['kode_barang']) ?>"
                                       required>
                                <div class="form-text text-muted">Kode unik untuk identifikasi barang</div>
                                <?php if($validation->hasError('kode_barang')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $validation->getError('kode_barang') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Nama Barang -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_barang" class="form-label">
                                    <i class="fas fa-tag me-1"></i> Nama Barang
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?= ($validation->hasError('nama_barang')) ? 'is-invalid' : '' ?>" 
                                       id="nama_barang" 
                                       name="nama_barang" 
                                       value="<?= old('nama_barang', $barang['nama_barang']) ?>"
                                       required>
                                <div class="form-text text-muted">Nama lengkap barang</div>
                                <?php if($validation->hasError('nama_barang')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $validation->getError('nama_barang') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Kategori -->
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label">
                                    <i class="fas fa-folder me-1"></i> Kategori
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?= ($validation->hasError('kategori')) ? 'is-invalid' : '' ?>" 
                                        id="kategori" 
                                        name="kategori" 
                                        required>
                                    <?php $old_kategori = old('kategori', $barang['kategori']); ?>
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
                                        <i class="fas fa-exclamation-circle me-1"></i>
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
            <option value="<?= $sup['kode_supplier'] ?>" 
                <?= old('kode_supplier', $barang['kode_supplier'] ?? '') == $sup['kode_supplier'] ? 'selected' : '' ?>>
                <?= $sup['kode_supplier'] ?> - <?= $sup['nama_supplier'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">
                                    <i class="fas fa-boxes me-1"></i> Stok
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control <?= ($validation->hasError('stok')) ? 'is-invalid' : '' ?>" 
                                           id="stok" 
                                           name="stok" 
                                           value="<?= old('stok', $barang['stok']) ?>" 
                                           min="0" 
                                           required>
                                    <span class="input-group-text">pcs</span>
                                </div>
                                <div class="form-text text-muted">Jumlah barang yang tersedia</div>
                                <?php if($validation->hasError('stok')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $validation->getError('stok') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Harga Beli -->
                            <div class="col-md-6 mb-3">
                                <label for="harga_beli" class="form-label">
                                    <i class="fas fa-money-bill-wave me-1"></i> Harga Beli
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control <?= ($validation->hasError('harga_beli')) ? 'is-invalid' : '' ?>" 
                                           id="harga_beli" 
                                           name="harga_beli" 
                                           value="<?= old('harga_beli', $barang['harga_beli']) ?>" 
                                           min="0" 
                                           required
                                           oninput="calculateMargin()">
                                </div>
                                <div class="form-text text-muted">Harga beli dari supplier</div>
                                <?php if($validation->hasError('harga_beli')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $validation->getError('harga_beli') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Harga Jual -->
                            <div class="col-md-6 mb-3">
                                <label for="harga_jual" class="form-label">
                                    <i class="fas fa-tag me-1"></i> Harga Jual
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control <?= ($validation->hasError('harga_jual')) ? 'is-invalid' : '' ?>" 
                                           id="harga_jual" 
                                           name="harga_jual" 
                                           value="<?= old('harga_jual', $barang['harga_jual']) ?>" 
                                           min="0" 
                                           required
                                           oninput="calculateMargin()">
                                </div>
                                <div class="form-text text-muted">Harga jual ke customer</div>
                                <?php if($validation->hasError('harga_jual')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $validation->getError('harga_jual') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Margin Info -->
                        <div class="alert alert-info" id="marginInfo">
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted">Margin:</small>
                                    <div class="h5 mb-0" id="marginAmount">Rp 0</div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Persentase Margin:</small>
                                    <div class="h5 mb-0" id="marginPercent">0%</div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Total Nilai Stok:</small>
                                    <div class="h5 mb-0" id="totalValue">Rp 0</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                            <div>
                                <button type="button" 
                                        onclick="if(confirm('Batalkan perubahan?')) window.location.href='<?= base_url('/barang') ?>'" 
                                        class="btn btn-outline-danger">
                                    <i class="fas fa-times me-2"></i> Batalkan
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo me-2"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Form Validation Tips -->
            <div class="alert alert-light border mt-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-lightbulb text-warning fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="mb-2"><strong>Tips Validasi Data:</strong></h6>
                        <ul class="mb-0 small">
                            <li>Kode barang harus unik dan tidak boleh kosong</li>
                            <li>Harga jual harus lebih besar dari harga beli</li>
                            <li>Stok tidak boleh bernilai negatif</li>
                            <li>Semua field bertanda (<span class="text-danger">*</span>) wajib diisi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Hitung margin saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    calculateMargin();
});

function calculateMargin() {
    const hargaBeli = parseInt(document.getElementById('harga_beli').value) || 0;
    const hargaJual = parseInt(document.getElementById('harga_jual').value) || 0;
    const stok = parseInt(document.getElementById('stok').value) || 0;
    
    const margin = hargaJual - hargaBeli;
    const marginPercent = hargaBeli > 0 ? ((margin / hargaBeli) * 100).toFixed(1) : 0;
    const totalValue = hargaJual * stok;
    
    document.getElementById('marginAmount').textContent = `Rp ${margin.toLocaleString('id-ID')}`;
    document.getElementById('marginPercent').textContent = `${marginPercent}%`;
    document.getElementById('totalValue').textContent = `Rp ${totalValue.toLocaleString('id-ID')}`;
    
    // Update warna margin
    const marginInfo = document.getElementById('marginInfo');
    if (margin < 0) {
        marginInfo.className = 'alert alert-danger';
    } else if (margin === 0) {
        marginInfo.className = 'alert alert-warning';
    } else {
        marginInfo.className = 'alert alert-success';
    }
}

function validateForm() {
    const hargaBeli = parseInt(document.getElementById('harga_beli').value);
    const hargaJual = parseInt(document.getElementById('harga_jual').value);
    const stok = parseInt(document.getElementById('stok').value);
    
    if (hargaJual <= hargaBeli) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            html: 'Harga jual harus lebih besar dari harga beli.<br><br>Apakah Anda yakin ingin melanjutkan?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Periksa Kembali'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('editForm').submit();
            }
        });
        return false;
    }
    
    if (stok < 0) {
        Swal.fire({
            icon: 'error',
            title: 'Stok Tidak Valid',
            text: 'Stok tidak boleh bernilai negatif.'
        });
        return false;
    }
    
    return true;
}

// Live validation untuk harga jual
document.getElementById('harga_jual').addEventListener('blur', function() {
    const hargaBeli = parseInt(document.getElementById('harga_beli').value);
    const hargaJual = parseInt(this.value);
    
    if (hargaJual <= hargaBeli) {
        this.classList.add('is-invalid');
        const feedback = this.nextElementSibling || document.createElement('div');
        feedback.className = 'invalid-feedback';
        feedback.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Harga jual harus lebih besar dari harga beli';
        if (!this.nextElementSibling) {
            this.parentElement.appendChild(feedback);
        }
    } else {
        this.classList.remove('is-invalid');
        if (this.nextElementSibling && this.nextElementSibling.className === 'invalid-feedback') {
            this.nextElementSibling.remove();
        }
    }
});
</script>

<?= $this->endSection(); ?>