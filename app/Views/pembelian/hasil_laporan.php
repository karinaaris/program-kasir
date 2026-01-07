<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Hasil Laporan Pembelian</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-chart-bar me-2"></i> Hasil Laporan Pembelian
                </h2>
                <div>
                    <a href="<?= base_url('pembelian/laporan') ?>" class="btn btn-secondary me-2">
                        <i class="fas fa-filter me-1"></i> Filter Baru
                    </a>
                    <a href="<?= base_url('pembelian/cetakLaporan') ?>?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&kode_supplier=<?= $kode_supplier ?>" 
                       class="btn btn-danger" target="_blank">
                        <i class="fas fa-print me-1"></i> Cetak PDF
                    </a>
                </div>
            </div>

            <!-- INFO PERIODE -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Periode Laporan:</h5>
                            <p class="mb-0">
                                <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($start_date)) ?> s/d <?= date('d/m/Y', strtotime($end_date)) ?>
                                <?php if($kode_supplier && isset($supplier['nama_supplier'])): ?>
                                    <br><strong>Supplier:</strong> <?= $supplier['kode_supplier'] ?> - <?= $supplier['nama_supplier'] ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="alert alert-success">
                                <h5 class="mb-0">Total Pembelian</h5>
                                <h3 class="mb-0 text-success">Rp <?= number_format($total['total_pembelian'] ?? 0, 0, ',', '.') ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL LAPORAN -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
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
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-file-excel fa-3x mb-3 d-block"></i>
                                            <h5 class="text-secondary">Tidak ada data pembelian</h5>
                                            <p class="small">Tidak ditemukan data pembelian dalam periode ini</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                            <!-- TOTAL -->
                            <?php if(!empty($pembelian)): ?>
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td style="color:black; font-weight:bold;" colspan="5" class="text-end">Total Keseluruhan :</td>
                                        <td class="text-end"><?= $total['total_qty'] ?? 0 ?> pcs</td>
                                        <td></td>
                                        <td class="text-danger text-end">
                                            Rp <?= number_format($total['total_pembelian'] ?? 0, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TOMBOL ACTION -->
            <div class="mt-4 text-center">
                <a href="<?= base_url('pembelian/laporan') ?>" class="btn btn-secondary me-2">
                    <i class="fas fa-redo me-1"></i> Filter Lain
                </a>
                <a href="<?= base_url('pembelian') ?>" class="btn btn-outline-primary">
                    <i class="fas fa-list me-1"></i> Data Pembelian
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>