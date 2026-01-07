<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Edit Penjualan</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Penjualan
                    </h4>
                </div>
                <div class="card-body">
                    
                    <!-- CEK JIKA TIDAK ADA DATA BARANG -->
                    <?php if(empty($barang)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Tidak ada data barang. Silahkan tambah data barang terlebih dahulu.
                        </div>
                        <a href="<?= base_url('barang/create') ?>" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>Tambah Barang
                        </a>
                        <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    <?php else: ?>
                    
                    <form action="<?= base_url('penjualan/update/' . $penjualan['id_jual']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT">
                        
                        <div class="row">
                            <!-- Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= isset($validation) && $validation->hasError('tanggal') ? 'is-invalid' : '' ?>" 
                                    id="tanggal" name="tanggal" value="<?= old('tanggal', $penjualan['tanggal']) ?>" required>
                                <?php if(isset($validation) && $validation->hasError('tanggal')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('tanggal') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Kode Barang -->
                            <div class="col-md-6 mb-3">
                                <label for="kode_barang" class="form-label">Barang <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($validation) && $validation->hasError('kode_barang') ? 'is-invalid' : '' ?>" 
                                    id="kode_barang" name="kode_barang" required>
                                    <option value="">Pilih Barang</option>
                                    <?php foreach($barang as $item): ?>
                                        <option value="<?= $item['kode_barang'] ?>" 
                                            <?= old('kode_barang', $penjualan['kode_barang']) == $item['kode_barang'] ? 'selected' : '' ?>
                                            data-stok="<?= $item['stok'] ?>"
                                            data-harga="<?= $item['harga_jual'] ?>">
                                            <?= $item['kode_barang'] ?> - <?= $item['nama_barang'] ?> 
                                            (Stok: <?= $item['stok'] ?>, Harga: Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(isset($validation) && $validation->hasError('kode_barang')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('kode_barang') ?>
                                    </div>
                                <?php endif; ?>
                                <small class="text-muted">Stok tersedia: <span id="stok-info"><?= isset($penjualan['nama_barang']) ? 'Stok akan diupdate otomatis' : '0' ?></span></small>
                            </div>

                            <!-- Qty -->
                            <div class="col-md-6 mb-3">
                                <label for="qty" class="form-label">Jumlah (Qty) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= isset($validation) && $validation->hasError('qty') ? 'is-invalid' : '' ?>" 
                                    id="qty" name="qty" value="<?= old('qty', $penjualan['qty']) ?>" min="1" required onchange="hitungTotal()">
                                <?php if(isset($validation) && $validation->hasError('qty')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('qty') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Harga Jual -->
                            <div class="col-md-6 mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?= isset($validation) && $validation->hasError('harga_jual') ? 'is-invalid' : '' ?>" 
                                        id="harga_jual" name="harga_jual" value="<?= old('harga_jual', $penjualan['harga_jual']) ?>" min="1" required onchange="hitungTotal()">
                                </div>
                                <?php if(isset($validation) && $validation->hasError('harga_jual')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('harga_jual') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Total -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control bg-light fw-bold text-success" 
                                        id="total" value="<?= isset($penjualan['total']) ? number_format($penjualan['total'], 0, ',', '.') : '0' ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="mt-4">
                            <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kodeBarangSelect = document.getElementById('kode_barang');
    const hargaJualInput = document.getElementById('harga_jual');
    const stokInfo = document.getElementById('stok-info');
    
    if (kodeBarangSelect && hargaJualInput && stokInfo) {
        // Update harga saat barang dipilih
        kodeBarangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            
            if (harga) {
                hargaJualInput.value = harga;
                stokInfo.textContent = 'Stok akan diupdate otomatis saat disimpan';
            } else {
                hargaJualInput.value = '';
                stokInfo.textContent = '0';
            }
            
            hitungTotal();
        });
        
        // Hitung total saat halaman pertama kali dimuat
        hitungTotal();
    }
});

function hitungTotal() {
    const qtyInput = document.getElementById('qty');
    const hargaInput = document.getElementById('harga_jual');
    const totalInput = document.getElementById('total');
    
    if (qtyInput && hargaInput && totalInput) {
        const qty = parseInt(qtyInput.value) || 0;
        const harga = parseInt(hargaInput.value) || 0;
        const total = qty * harga;
        
        totalInput.value = total.toLocaleString('id-ID');
    }
}
</script>

<?= $this->endSection() ?>