<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Pembelian</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-shopping-cart me-2"></i> Data Pembelian
                </h2>
                <div>
                    <a href="<?= base_url('pembelian/laporan') ?>" class="btn btn-info me-2">
                    <i class="fas fa-file-alt me-1"></i> Laporan
                    </a>
                    <a href="<?= base_url('pembelian/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i> Tambah Data
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <form method="GET" action="<?= base_url('pembelian') ?>" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari kode barang atau tanggal..."
                        value="<?= $_GET['search'] ?? '' ?>">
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
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered mb-0">
                            <thead class="table-info">
                                <tr>
                                    <th style="color:black; font-weight:bold;" width="5%">No</th>
                                    <th style="color:black; font-weight:bold;">Tanggal</th>
                                    <th style="color:black; font-weight:bold;">Supplier</th>
                                    <th style="color:black; font-weight:bold;">Kode Barang</th>
                                    <th style="color:black; font-weight:bold;">Nama Barang</th>
                                    <th style="color:black; font-weight:bold;">Qty</th>
                                    <th style="color:black; font-weight:bold;">Harga Beli</th>
                                    <th style="color:black; font-weight:bold;">Total</th>
                                    <th style="color:black; font-weight:bold;" width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if(!empty($pembelian)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach($pembelian as $item): ?>
                                        <tr>
                                            <td style="color:black"><?= $no++ ?></td>
                                            <td style="color:black"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                            <td style="color:black">
                                                <?= $item['nama_supplier'] ?? '-' ?>
                                                <?php if(isset($item['kode_supplier'])): ?>
                                                    <br><small class="text-muted"><?= $item['kode_supplier'] ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="text-primary"><?= $item['kode_barang'] ?></span>
                                            </td>
                                            <td style="color:black"><?= $item['nama_barang'] ?? $item['kode_barang'] ?></td>
                                            <td style="color:black" class="text-end"><?= $item['qty'] ?> pcs</td>
                                            <td style="color:black" class="text-end">Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?></td>
                                            <td class="fw-bold text-danger text-end">
                                                Rp <?= number_format($item['total'], 0, ',', '.') ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= base_url('pembelian/edit/' . $item['id_beli']) ?>" 
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?= base_url('pembelian/delete/' . $item['id_beli']) ?>" 
                                                    class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Yakin ingin menghapus pembelian ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                                            <h5 class="text-secondary">Tidak ada data pembelian</h5>
                                            <p class="small">Mulai dengan menambahkan data pembelian baru</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- TOTAL YANG DIPERBAIKI -->
                    <?php if(!empty($pembelian)): ?>
                        <?php 
                            $totalQty = array_sum(array_column($pembelian, 'qty'));
                            $totalPembelian = array_sum(array_column($pembelian, 'total'));
                        ?>
                        <div class="mt-4 pt-3 border-top">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="text-muted">
                                        Total data: <span class="fw-bold"><?= count($pembelian) ?> pembelian</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless mb-0 float-end" style="width: auto;">
                                        <tr>
                                            <td class="text-end pe-3" style="font-weight: bold;">Total Qty:</td>
                                            <td class="text-end pe-3" style="font-weight: bold; color: #0d6efd;">
                                                <?= $totalQty ?> pcs
                                            </td>
                                            <td class="text-end pe-3" style="font-weight: bold;">Grand Total:</td>
                                            <td class="text-end" style="font-weight: bold; color: #dc3545;">
                                                Rp <?= number_format($totalPembelian, 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>