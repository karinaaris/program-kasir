<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Barang</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-boxes me-2"></i> Data Barang
                </h2>
                <div>
                    <a href="<?= base_url('barang/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i>Tambah Data
                    </a>
                    <a href="<?= base_url('barang/laporan') ?>" class="btn btn-info me-2">
                        <i class="fas fa-chart-bar me-1"></i>Laporan
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <form method="GET" action="<?= base_url('barang') ?>" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari kode barang / nama barang..."
                        value="<?= $_GET['search'] ?? '' ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

            <!-- REKAPAN TOTAL (DITAMBAHKAN DI SINI) -->
            <?php if(!empty($barang)): ?>
                <?php 
                    $totalBarang = count($barang);
                    $totalStok = array_sum(array_column($barang, 'stok'));
                    $totalHargaBeli = array_sum(array_column($barang, 'harga_beli'));
                    $totalHargaJual = array_sum(array_column($barang, 'harga_jual'));
                ?>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Barang</h6>
                                        <h4 class="mb-0"><?= $totalBarang ?></h4>
                                    </div>
                                    <i class="fas fa-box fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Stok</h6>
                                        <h4 class="mb-0"><?= $totalStok ?> pcs</h4>
                                    </div>
                                    <i class="fas fa-cubes fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Harga Beli</h6>
                                        <h4 class="mb-0">Rp <?= number_format($totalHargaBeli, 0, ',', '.') ?></h4>
                                    </div>
                                    <i class="fas fa-arrow-down fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Harga Jual</h6>
                                        <h4 class="mb-0">Rp <?= number_format($totalHargaJual, 0, ',', '.') ?></h4>
                                    </div>
                                    <i class="fas fa-arrow-up fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- FLASH MESSAGE -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- TABLE -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <?php if(!empty($barang)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-info">
                                    <tr>
                                        <th style="color:black; font-weight:bold;" width="5%">No</th>
                                        <th style="color:black; font-weight:bold;">Supplier</th>
                                        <th style="color:black; font-weight:bold;">Kode</th>
                                        <th style="color:black; font-weight:bold;">Nama Barang</th>
                                        <th style="color:black; font-weight:bold;">Kategori</th>
                                        <th style="color:black; font-weight:bold;">Stok</th>
                                        <th style="color:black; font-weight:bold;">Harga Beli</th>
                                        <th style="color:black; font-weight:bold;">Harga Jual</th>
                                        <th style="color:black; font-weight:bold;" width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach($barang as $item): ?>
                                        <tr>
                                            <td style="color:black"><?= $no++ ?></td>
                                            <td style="color:black">
                                                <?= $item['nama_supplier'] ?? '-' ?>
                                                <?php if(isset($item['kode_supplier'])): ?>
                                                    <br><small class="text-muted"><?= $item['kode_supplier'] ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td style="color:blue"><?= $item['kode_barang'] ?></td>
                                            <td style="color:black"><?= $item['nama_barang'] ?></td>
                                            <td style="color:black"><?= $item['kategori'] ?></td>
                                            <td style="color:black"><?= $item['stok'] ?> pcs</td>
                                            <td style="color:black">Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?></td>
                                            <td class="fw-bold text-success">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                                            <td class="text-center">
                                                <a href="<?= base_url('barang/edit/' . $item['id_barang']) ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?= base_url('barang/delete/' . $item['id_barang']) ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-light fw-bold">
                                    <?php 
                                        $totalStok = array_sum(array_column($barang, 'stok'));
                                        $totalHargaBeli = array_sum(array_column($barang, 'harga_beli'));
                                        $totalHargaJual = array_sum(array_column($barang, 'harga_jual'));
                                    ?>
                                    <tr>
                                        <td style="color:black" colspan="4" class="text-end">Total :</td>
                                        <td><?= $totalStok ?> pcs</td>
                                        <td>Rp <?= number_format($totalHargaBeli, 0, ',', '.') ?></td>
                                        <td colspan="2" class="text-success">
                                            Rp <?= number_format($totalHargaJual, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- TAMPILAN KOSONG YANG LEBIH RAPI -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-box-open fa-4x text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">Tidak ada data barang</h4>
                            <p class="text-muted mb-4">Silakan tambahkan data barang terlebih dahulu</p>
                            <a href="<?= base_url('barang/create') ?>" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i>Tambah Barang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PAGINATION (OPSIONAL) -->
            <?php if(isset($pager) && !empty($barang)): ?>
                <div class="d-flex justify-content-center mt-3">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?= $this->endSection() ?>