<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Detail Supplier - <?= $supplier['nama_supplier'] ?></title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-primary">
                        <i class="fas fa-truck me-2"></i> Detail Supplier
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url('supplier') ?>">Data Supplier</a></li>
                            <li class="breadcrumb-item active"><?= $supplier['kode_supplier'] ?></li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?= base_url('supplier') ?>" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="<?= base_url('supplier/edit/' . $supplier['id_supplier']) ?>" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                </div>
            </div>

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

            <!-- STATISTIK CARD -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Total Transaksi</h6>
                                    <h3 class="mb-0"><?= $jumlah_transaksi ?></h3>
                                </div>
                                <i class="fas fa-exchange-alt fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Total Pembelian</h6>
                                    <h3 class="mb-0">Rp <?= number_format($total_pembelian, 0, ',', '.') ?></h3>
                                </div>
                                <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Total Qty</h6>
                                    <h3 class="mb-0"><?= number_format($total_qty, 0, ',', '.') ?></h3>
                                </div>
                                <i class="fas fa-box fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-dark-50">Jumlah Barang</h6>
                                    <h3 class="mb-0"><?= count($barang) ?></h3>
                                </div>
                                <i class="fas fa-boxes fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMASI SUPPLIER CARD -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: #d1ecf1; color: #0c5460; font-weight: bold;">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Supplier
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%" class="text-muted">Kode Supplier</th>
                                    <td width="65%">
                                        <span class="badge bg-primary fs-6"><?= $supplier['kode_supplier'] ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Nama Supplier</th>
                                    <td><strong style="color:black"><?= $supplier['nama_supplier'] ?></strong></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Tanggal Registrasi</th>
                                    <td style="color:black"><?= date('d/m/Y', strtotime($supplier['created_at'])) ?></td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%" class="text-muted">Alamat</th>
                                    <td width="65%" style="color:black"><?= $supplier['alamat'] ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">No HP</th>
                                    <td style="color:black"><?= $supplier['telepon'] ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Email</th>
                                    <td style="color:black"><?= $supplier['email'] ?? '-' ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DAFTAR BARANG SUPPLIER -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: #d1ecf1; color: #0c5460; font-weight: bold;">
                    <h5 class="mb-0">
                        <i class="fas fa-boxes me-2"></i>Daftar Barang
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($barang)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead style="background-color: #d1ecf1;">
                                    <tr>
                                        <th style="color:black; font-weight:bold;" width="5%">No</th>
                                        <th style="color:black; font-weight:bold;">Kode Barang</th>
                                        <th style="color:black; font-weight:bold;">Nama Barang</th>
                                        <th style="color:black; font-weight:bold;">Kategori</th>
                                        <th style="color:black; font-weight:bold;">Harga Beli</th>
                                        <th style="color:black; font-weight:bold;">Harga Jual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $noBarang = 1; ?>
                                    <?php foreach($barang as $item): ?>
                                        <tr>
                                            <td style="color:black"><?= $noBarang++ ?></td>
                                            <td style="color:blue"><?= $item['kode_barang'] ?></td>
                                            <td style="color:black"><?= $item['nama_barang'] ?></td>
                                            <td style="color:black"><?= $item['kategori'] ?></td>
                                            <td style="color:black">
                                                <?php if($item['harga_beli']): ?>
                                                    Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td style="color:black">
                                                <?php if($item['harga_jual']): ?>
                                                    Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">Belum ada data barang dari supplier ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- RIWAYAT PEMBELIAN -->
            <div class="card">
                <div class="card-header" style="background-color: #d1ecf1; color: #0c5460; font-weight: bold;">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Pembelian
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($pembelian)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead style="background-color: #d1ecf1;">
                                    <tr>
                                        <th style="color:black; font-weight:bold;" width="5%">No</th>
                                        <th style="color:black; font-weight:bold;">Tanggal</th>
                                        
                                        <th style="color:black; font-weight:bold;">Nama Barang</th>
                                        <th style="color:black; font-weight:bold;">Kategori</th>
                                        <th style="color:black; font-weight:bold;" class="text-center">Qty</th>
                                        <th style="color:black; font-weight:bold;" class="text-center">Harga Beli</th>
                                        <th style="color:black; font-weight:bold;" class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $noPembelian = 1; ?>
                                    <?php foreach($pembelian as $item): ?>
                                        <tr>
                                            <td style="color:black"><?= $noPembelian++ ?></td>
                                            <td style="color:black"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                          
                                            <td style="color:black"><?= $item['nama_barang'] ?></td>
                                            <td style="color:black"><?= $item['kategori'] ?></td>
                                            <td class="text-center" style="color:black"><?= $item['qty'] ?></td>
                                            <td class="text-center" style="color:black">
                                                <?php if($item['harga_beli']): ?>
                                                    Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center fw-bold" style="color:black">
                                                Rp <?= number_format($item['total'], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold" style="background-color: #f8f9fa;">
                                        <td colspan="5" style="color:black; text-align:right">TOTAL</td>
                                        <td style="color:black; text-align:center"><?= number_format($total_qty, 0, ',', '.') ?></td>
                                        <td colspan="2" style="color:black; text-align:center">
                                            Rp <?= number_format($total_pembelian, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">Belum ada riwayat pembelian dari supplier ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="mt-4 d-flex justify-content-between align-items-center">
                <form action="<?= base_url('supplier/delete/' . $supplier['id_supplier']) ?>" method="POST" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Yakin ingin menghapus supplier <?= $supplier['nama_supplier'] ?>?')">
                        <i class="fas fa-trash me-1"></i>Hapus Supplier
                    </button>
                </form>
                
                <div>
                    <a href="<?= base_url('pembelian/create?supplier=' . $supplier['kode_supplier']) ?>" class="btn btn-success me-2">
                        <i class="fas fa-cart-plus me-1"></i>Tambah Pembelian
                    </a>
                    <a href="<?= base_url('barang/create?supplier=' . $supplier['kode_supplier']) ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Barang
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>