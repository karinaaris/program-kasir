<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Tambah Pembelian</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Pembelian
                    </h4>
                </div>
                
                <div class="card-body">
                    <form action="<?= base_url('pembelian/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal Pembelian</label>
                                <input type="date" 
                                       class="form-control <?= ($validation->hasError('tanggal')) ? 'is-invalid' : '' ?>" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       value="<?= date('Y-m-d') ?>" 
                                       required>
                                <?php if($validation->hasError('tanggal')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('tanggal') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="kode_barang" class="form-label">Pilih Barang</label>
                                <select class="form-control <?= ($validation->hasError('kode_barang')) ? 'is-invalid' : '' ?>" 
                                        id="kode_barang" 
                                        name="kode_barang" 
                                        required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $item): ?>
                                        <option value="<?= $item['kode_barang'] ?>"
                                            data-harga="<?= $item['harga_beli'] ?>"
                                            data-stok="<?= $item['stok'] ?>">
                                            <?= $item['kode_barang'] ?> - <?= $item['nama_barang'] ?> 
                                            (Stok: <?= $item['stok'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if($validation->hasError('kode_barang')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('kode_barang') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
<!-- Tambahkan field supplier setelah pilih barang -->
<div class="col-md-6 mb-3">
    <label for="kode_supplier" class="form-label">Supplier</label>
    <select class="form-control" id="kode_supplier" name="kode_supplier">
        <option value="">-- Pilih Supplier --</option>
        <?php foreach($supplier as $sup): ?>
            <option value="<?= $sup['kode_supplier'] ?>" <?= old('kode_supplier') == $sup['kode_supplier'] ? 'selected' : '' ?>>
                <?= $sup['kode_supplier'] ?> - <?= $sup['nama_supplier'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

                            <div class="col-md-4 mb-3">
                                <label for="qty" class="form-label">Quantity</label>
                                <input type="number" 
                                       class="form-control <?= ($validation->hasError('qty')) ? 'is-invalid' : '' ?>" 
                                       id="qty" 
                                       name="qty" 
                                       min="1" 
                                       value="<?= old('qty') ?>" 
                                       required
                                       oninput="hitungTotal()">
                                <?php if($validation->hasError('qty')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('qty') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="harga_beli" class="form-label">Harga Beli</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control <?= ($validation->hasError('harga_beli')) ? 'is-invalid' : '' ?>" 
                                           id="harga_beli" 
                                           name="harga_beli" 
                                           min="1" 
                                           value="<?= old('harga_beli') ?>" 
                                           required
                                           oninput="hitungTotal()">
                                </div>
                                <?php if($validation->hasError('harga_beli')): ?>
                                    <div class="invalid-feedback d-block">
                                        <?= $validation->getError('harga_beli') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="total" class="form-label">Total</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" 
                                           class="form-control bg-light" 
                                           id="total" 
                                           name="total" 
                                           readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between">
                                    <a href="<?= base_url('pembelian') ?>" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali
                                    </a>
                                    <div>
                                        <button type="reset" class="btn btn-warning me-2">
                                            <i class="fas fa-redo me-1"></i> Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk mengambil harga barang saat dipilih
document.getElementById('kode_barang').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var harga = selectedOption.getAttribute('data-harga');
    var stok = selectedOption.getAttribute('data-stok');
    
    if (harga) {
        document.getElementById('harga_beli').value = harga;
        hitungTotal();
    }
    
    // Tampilkan info stok
    if (stok) {
        // Optional: Beri informasi stok tersedia
    }
});

// Fungsi menghitung total
function hitungTotal() {
    var qty = document.getElementById('qty').value;
    var harga = document.getElementById('harga_beli').value;
    
    if (qty && harga) {
        var total = qty * harga;
        document.getElementById('total').value = formatRupiah(total);
    } else {
        document.getElementById('total').value = '';
    }
}

// Fungsi format rupiah
function formatRupiah(angka) {
    var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return rupiah;
}
</script>

<?= $this->endSection() ?>