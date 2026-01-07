<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Laporan Barang</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <!-- FILTER LAPORAN -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Laporan</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="<?= base_url('barang/laporan') ?>" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Jenis Laporan</label>
                            <select name="jenis" class="form-select" onchange="this.form.submit()">
                                <option value="keseluruhan" <?= ($jenis ?? 'keseluruhan') == 'keseluruhan' ? 'selected' : '' ?>>Keseluruhan</option>
                                <option value="bulanan" <?= ($jenis ?? '') == 'bulanan' ? 'selected' : '' ?>>Per Bulan</option>
                            </select>
                        </div>
                        
                        <?php if(($jenis ?? '') == 'bulanan'): ?>
                        <div class="col-md-3">
                            <label class="form-label">Bulan</label>
                            <select name="bulan" class="form-select" onchange="this.form.submit()">
                                <?php for($i = 1; $i <= 12; $i++): ?>
                                    <?php 
                                    $monthValue = date('Y') . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $monthName = date('F', mktime(0, 0, 0, $i, 1));
                                    ?>
                                    <option value="<?= $monthValue ?>" 
                                        <?= ($bulan ?? date('Y-m')) == $monthValue ? 'selected' : '' ?>>
                                        <?= $monthName ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-select" onchange="this.form.submit()">
                                <?php for($year = date('Y'); $year >= 2020; $year--): ?>
                                    <option value="<?= $year ?>" 
                                        <?= ($tahun ?? date('Y')) == $year ? 'selected' : '' ?>>
                                        <?= $year ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Filter
                            </button>
                            <a href="<?= base_url('barang/laporan') ?>" class="btn btn-secondary ms-2">
                                <i class="fas fa-sync me-1"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- HEADER LAPORAN -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>LAPORAN DATA BARANG
                        </h4>
                        <div>
 <a href="<?= base_url('barang/print-pdf?jenis=' . ($jenis ?? '') . '&bulan=' . ($bulan ?? '') . '&tahun=' . ($tahun ?? '')) ?>" 
           class="btn btn-danger btn-sm" target="_blank">
            <i class="fas fa-file-pdf me-1"></i>Print PDF
        </a>
                            <a href="<?= base_url('barang') ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary">Informasi Laporan</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="120">Jenis Laporan</td>
                                    <td>: 
                                        <strong>
                                            <?php if(($jenis ?? '') == 'bulanan'): ?>
                                                Laporan Per Bulan
                                            <?php else: ?>
                                                Laporan Keseluruhan
                                            <?php endif; ?>
                                        </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Periode</td>
                                    <td>: 
                                        <strong class="text-success">
                                            <?php 
                                            if(($jenis ?? '') == 'bulanan' && isset($bulan)) {
                                                // Format: "Januari 2024"
                                                echo date('F Y', strtotime($bulan));
                                            } else {
                                                echo 'Keseluruhan';
                                            }
                                            ?>
                                        </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tanggal Cetak</td>
                                    <td>: <?= date('d/m/Y H:i:s') ?></td>
                                </tr>
                                <tr>
                                    <td>Total Barang</td>
                                    <td>: <span class="badge bg-info"><?= count($barang ?? []) ?> item</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Ringkasan Nilai</h5>
                            <table class="table table-sm table-bordered">
                                <tr class="table-light">
                                    <td>Total Nilai Beli (Stok)</td>
                                    <td class="text-end">Rp <?= isset($totalNilaiBeli) ? number_format($totalNilaiBeli, 0, ',', '.') : '0' ?></td>
                                </tr>
                                <tr class="table-light">
                                    <td>Total Nilai Jual (Stok)</td>
                                    <td class="text-end">Rp <?= isset($totalNilaiJual) ? number_format($totalNilaiJual, 0, ',', '.') : '0' ?></td>
                                </tr>
                                <tr class="table-success">
                                    <td><strong>Total Margin Potensial</strong></td>
                                    <td class="text-end"><strong>Rp <?= isset($totalMargin) ? number_format($totalMargin, 0, ',', '.') : '0' ?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- TABEL DATA BARANG -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                         <thead class="table-info text-dark fw-bold">
    <tr>
        <th class="text-center">No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th class="text-center">Stok</th>
        <th class="text-end">Harga Beli</th>
        <th class="text-end">Harga Jual</th>
        <th class="text-end">Nilai Beli (Stok)</th>
        <th class="text-end">Nilai Jual (Stok)</th>
        <th class="text-end">Margin (Stok)</th>
        <th class="text-center">Status</th>
    </tr>
</thead>

                            <tbody>
                                <?php if(!empty($barang)): ?>
                                <?php 
                                $no = 1;
                                $grandTotalBeli = 0;
                                $grandTotalJual = 0;
                                $grandTotalMargin = 0;
                                $grandTotalStok = 0;
                                ?>
                                <?php foreach($barang as $item): ?>
                                    <?php 
                                    $nilaiBeli = $item['harga_beli'] * $item['stok'];
                                    $nilaiJual = $item['harga_jual'] * $item['stok'];
                                    $margin = $nilaiJual - $nilaiBeli;
                                    
                                    $grandTotalBeli += $nilaiBeli;
                                    $grandTotalJual += $nilaiJual;
                                    $grandTotalMargin += $margin;
                                    $grandTotalStok += $item['stok'];
                                    
                                    $statusStok = '';
                                    if ($item['stok'] == 0) {
                                        $statusStok = '<span class="badge bg-danger">Habis</span>';
                                    } elseif ($item['stok'] < 10) {
                                        $statusStok = '<span class="badge bg-warning">Menipis</span>';
                                    } else {
                                        $statusStok = '<span class="badge bg-success">Aman</span>';
                                    }
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= $item['kode_barang'] ?></td>
                                        <td><?= $item['nama_barang'] ?></td>
                                        <td><?= $item['kategori'] ?></td>
                                        <td class="text-center"><?= $item['stok'] ?> pcs</td>
                                        <td class="text-end">Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?></td>
                                        <td class="text-end">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                                        <td class="text-end">Rp <?= number_format($nilaiBeli, 0, ',', '.') ?></td>
                                        <td class="text-end">Rp <?= number_format($nilaiJual, 0, ',', '.') ?></td>
                                        <td class="text-end <?= $margin < 0 ? 'text-danger' : 'text-success' ?>">
                                            Rp <?= number_format($margin, 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center"><?= $statusStok ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada data barang untuk periode ini</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if(!empty($barang)): ?>
                            <tfoot class="table-secondary">
                                <tr>
                                    <th colspan="7" class="text-end">TOTAL KESELURUHAN:</th>
                                    <th class="text-end">Rp <?= number_format($grandTotalBeli, 0, ',', '.') ?></th>
                                    <th class="text-end">Rp <?= number_format($grandTotalJual, 0, ',', '.') ?></th>
                                    <th class="text-end">Rp <?= number_format($grandTotalMargin, 0, ',', '.') ?></th>
                                    <th class="text-center">
                                        Total Stok: <span class="text-primary"><?= $grandTotalStok ?> pcs</span>
                                    </th>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                    
                    <!-- CATATAN -->
                    <div class="mt-4 p-3 border rounded bg-light">
                        <h6><i class="fas fa-sticky-note me-2"></i>Catatan:</h6>
                        <ul class="mb-0">
                            <li>Laporan ini menampilkan data barang dan perhitungan nilai stok</li>
                            <li>Margin dihitung berdasarkan selisih harga jual dan harga beli dikalikan stok</li>
                            <li>Status stok: <span class="badge bg-danger">Habis</span> (stok = 0), 
                                <span class="badge bg-warning">Menipis</span> (stok < 10), 
                                <span class="badge bg-success">Aman</span> (stok ≥ 10)</li>
                            <li>Data diambil per <?= date('d F Y H:i:s') ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>