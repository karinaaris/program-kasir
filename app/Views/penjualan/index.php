<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Penjualan</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-cash-register me-2"></i> Data Penjualan
                </h2>
                <div>
                    <a href="<?= base_url('penjualan/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i>Tambah Penjualan
                    </a>
                    <a href="<?= base_url('penjualan/laporan') ?>" class="btn btn-info me-2">
            <i class="fas fa-chart-bar me-1"></i>Laporan
        </a>
                    <a href="<?= base_url('penjualan/printPdf') ?>" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i>Print PDF
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <form method="GET" action="<?= base_url('penjualan') ?>" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari kode barang / nama barang / kategori..."
                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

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
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-info">
                            <tr>
                                <th style="color:black; font-weight:bold;" width="5%">No</th>
                                <th style="color:black; font-weight:bold;">Tanggal</th>
                                <th style="color:black; font-weight:bold;">Kode Barang</th>
                                <th style="color:black; font-weight:bold;">Nama Barang</th>
                                <th style="color:black; font-weight:bold;">Kategori</th>
                                <th style="color:black; font-weight:bold;">Qty</th>
                                <th style="color:black; font-weight:bold;">Harga Jual</th>
                                <th style="color:black; font-weight:bold;">Total</th>
                                <th style="color:black; font-weight:bold;" width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $no = 1; 
                            $totalQty = 0;
                            $totalPenjualan = 0;
                            
                            if (!empty($penjualan) && is_array($penjualan)): 
                                foreach($penjualan as $item): 
                                    $totalQty += isset($item['qty']) ? $item['qty'] : 0;
                                    $totalPenjualan += isset($item['total']) ? $item['total'] : 0;
                            ?>
                                <tr>
                                    <td style="color:black"><?= $no++ ?></td>
                                    <td style="color:black"><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                                    <td style="color:blue"><?= isset($item['kode_barang']) ? $item['kode_barang'] : '-' ?></td>
                                    <td style="color:black"><?= isset($item['nama_barang']) ? $item['nama_barang'] : '-' ?></td>
                                    <td style="color:black"><?= isset($item['kategori']) ? $item['kategori'] : '-' ?></td>
                                    <td style="color:black"><?= isset($item['qty']) ? $item['qty'] . ' pcs' : '-' ?></td>
                                    <td style="color:black">Rp <?= isset($item['harga_jual']) ? number_format($item['harga_jual'], 0, ',', '.') : '0' ?></td>
                                    <td class="fw-bold text-success">
                                        Rp <?= isset($item['total']) ? number_format($item['total'], 0, ',', '.') : '0' ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="<?= base_url('penjualan/edit/' . (isset($item['id_jual']) ? $item['id_jual'] : '')) ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?= base_url('penjualan/delete/' . (isset($item['id_jual']) ? $item['id_jual'] : '')) ?>" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-receipt fa-2x mb-3 d-block"></i>
                                        Tidak ada data penjualan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <!-- TOTAL -->
                        <?php if (!empty($penjualan) && is_array($penjualan)): ?>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="5" class="text-end">Total :</td>
                                <td><?= $totalQty ?> pcs</td>
                                <td colspan="3" class="text-success">
                                    Rp <?= number_format($totalPenjualan, 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>

                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>