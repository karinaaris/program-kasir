<?= $this->extend('layout/default') ?> <!-- AGAR MENU DI SAMPING TETAP MUNCUL -->

<?= $this->section('title') ?>
<title>Data Tiket</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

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
    

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">Data Barang</h2>
                </div>
                    <div>
                        <a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-success me-2">
                            <i class="fas fa-plus me-1"></i>Tambah Data
                        </a>
                        <a href="<?= base_url('transaksi/printPdf') ?>" class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i>Print PDF
                        </a>
                    </div><br>
                

                <form method="GET" action="<?= base_url('transaksi'); ?>" class="mb-3">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control"
                        placeholder="Cari kode barang / nama barang..."
                        value="<?= $keyword ?? '' ?>">

                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </form>


                <?php if(session()->getFlashdata('pesan')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('pesan') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

              
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead class="table-primary table-hover table-borderless">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Seri</th>
                                        <th>Harga Produksi</th>
                                        <th>Margin Keuntungan 20%</th>
                                        <th>Harga Jual</th>
                                        <th width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach($transaksi as $t): ?>
                                        <?php 
                                            $margin = $t['harga_produksi'] * 0.2;
                                            $harga_jual = $t['harga_produksi'] + $margin;
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $t['kode_barang'] ?></td>
                                            <td><?= $t['nama_barang'] ?></td>
                                            <td><?= $t['seri'] ?></td>
                                            <td>Rp <?= number_format($t['harga_produksi'], 0, ',', '.') ?></td>
                                            <td>Rp <?= number_format($margin, 0, ',', '.') ?></td>
                                            <td class="fw-bold text-success">Rp <?= number_format($harga_jual, 0, ',', '.') ?></td>
                                    <!-- AKSI -->
                                            <td class="text-center">
                                                <a href="<?= base_url('transaksi/edit/' . $t['kode_barang']) ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?= base_url('transaksi/delete/' . $t['kode_barang']) ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if(empty($transaksi)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="fas fa-database fa-2x mb-3 d-block"></i>
                                                Tidak ada data barang
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                

                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?= $this->endSection() ?>
