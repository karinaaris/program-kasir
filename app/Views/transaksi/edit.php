
<?= $this->extend('layout/default'); ?> <!-- AGAR MENU DISAMPING TETAP MUNCUL -->

<?= $this->section('title') ?>
<title>Data Tiket</title>
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
   
    
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-warning">Edit Data</h2>
                </div>
</div>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Form Edit Data</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('transaksi/update/' . $transaksi['kode_barang']) ?>" method="POST">
                            <?= csrf_field() ?>
      
                            
                            <div class="mb-3">
                                <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= ($validation->hasError('kode_barang')) ? 'is-invalid' : '' ?>" 
                                       id="kode_barang" name="kode_barang" value="<?= old('kode_barang', $transaksi['kode_barang']) ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('kode_barang') ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= ($validation->hasError('nama_barang')) ? 'is-invalid' : '' ?>" 
                                       id="nama_barang" name="nama_barang" value="<?= old('nama_barang', $transaksi['nama_barang']) ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('nama_barang') ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="seri" class="form-label">Seri Barang</label>
                                <input type="text" class="form-control" id="seri" name="seri" 
                                       value="<?= old('seri', $transaksi['seri']) ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="harga_produksi" class="form-label">Harga Produksi <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= ($validation->hasError('harga_produksi')) ? 'is-invalid' : '' ?>" 
                                       id="harga_produksi" name="harga_produksi" value="<?= old('harga_produksi', $transaksi['harga_produksi']) ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('harga_produksi') ?>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?= $this->endSection(); ?>