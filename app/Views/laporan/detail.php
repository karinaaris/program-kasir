<?php
// app/Views/laporan/detail.php
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Detail Transaksi - Sistem Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-primary mb-1">
                        <i class="fas fa-list me-2"></i>Detail Transaksi
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('kas') ?>">Kas</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('laporan/labaRugi') ?>">Laporan Laba Rugi</a></li>
                            <li class="breadcrumb-item active">Detail Transaksi</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?= base_url('laporan/labaRugi') ?>" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-primary">
                        <i class="fas fa-print me-1"></i>Print
                    </button>
                </div>
            </div>

            <!-- PERIODE INFO -->
            <div class="card border-info mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="text-info mb-3">
                                <i class="fas fa-calendar me-2"></i>
                                Periode: <?= $nama_bulan ? $nama_bulan . ' ' . $tahun : 'Tahun ' . $tahun ?>
                            </h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted">Total Transaksi:</small>
                                    <div class="h5"><?= count($data_kas) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Kas Masuk:</small>
                                    <div class="h5 text-success">
                                        <?= count(array_filter($data_kas, function($item) { 
                                            return $item['jenis'] == 'Masuk'; 
                                        })) ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Kas Keluar:</small>
                                    <div class="h5 text-danger">
                                        <?= count(array_filter($data_kas, function($item) { 
                                            return $item['jenis'] == 'Keluar'; 
                                        })) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-end">
                                <a href="<?= base_url('laporan/labaRugi') ?>?tahun=<?= $tahun ?>&bulan=<?= $bulan ?? 'all' ?>" 
                                   class="btn btn-primary">
                                    <i class="fas fa-chart-line me-1"></i>Lihat Laporan Laba Rugi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLE DETAIL -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>Daftar Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($data_kas)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Tanggal</th>
                                        <th>Keterangan</th>
                                        <th width="10%">Jenis</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    $total_masuk = 0;
                                    $total_keluar = 0;
                                    ?>
                                    <?php foreach($data_kas as $item): ?>
                                        <?php
                                        if($item['jenis'] == 'Masuk') {
                                            $total_masuk += $item['jumlah'];
                                        } else {
                                            $total_keluar += $item['jumlah'];
                                        }
                                        
                                        // Tentukan kategori
                                        $kategori = 'Lainnya';
                                        $badge_class = 'bg-secondary';
                                        
                                        if($item['jenis'] == 'Masuk') {
                                            if(isset($item['sumber']) && $item['sumber'] == 'penjualan' || 
                                               stripos(strtolower($item['keterangan']), 'jual') !== false ||
                                               stripos(strtolower($item['keterangan']), 'penjualan') !== false) {
                                                $kategori = 'Penjualan';
                                                $badge_class = 'bg-success';
                                            } else {
                                                $kategori = 'Pendapatan Lain';
                                                $badge_class = 'bg-info';
                                            }
                                        } else {
                                            if(isset($item['sumber']) && $item['sumber'] == 'pembelian' || 
                                               stripos(strtolower($item['keterangan']), 'beli') !== false ||
                                               stripos(strtolower($item['keterangan']), 'pembelian') !== false) {
                                                $kategori = 'Pembelian';
                                                $badge_class = 'bg-danger';
                                            } elseif(stripos(strtolower($item['keterangan']), 'gaji') !== false ||
                                                    stripos(strtolower($item['keterangan']), 'listrik') !== false ||
                                                    stripos(strtolower($item['keterangan']), 'operasional') !== false) {
                                                $kategori = 'Operasional';
                                                $badge_class = 'bg-warning';
                                            } else {
                                                $kategori = 'Beban Lain';
                                                $badge_class = 'bg-secondary';
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                            <td><?= htmlspecialchars($item['keterangan']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $item['jenis'] == 'Masuk' ? 'success' : 'danger' ?>">
                                                    <?= $item['jenis'] ?>
                                                </span>
                                            </td>
                                            <td class="<?= $item['jenis'] == 'Masuk' ? 'text-success' : 'text-danger' ?> fw-bold">
                                                Rp <?= number_format($item['jumlah'], 0, ',', '.') ?>
                                            </td>
                                            <td>
                                                <span class="badge <?= $badge_class ?>"><?= $kategori ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">TOTAL:</td>
                                        <td>
                                            <span class="badge bg-success">Masuk: <?= number_format($total_masuk, 0, ',', '.') ?></span><br>
                                            <span class="badge bg-danger">Keluar: <?= number_format($total_keluar, 0, ',', '.') ?></span>
                                        </td>
                                        <td class="fw-bold">
                                            <div class="text-success">Masuk: Rp <?= number_format($total_masuk, 0, ',', '.') ?></div>
                                            <div class="text-danger">Keluar: Rp <?= number_format($total_keluar, 0, ',', '.') ?></div>
                                            <div class="text-primary">Saldo: Rp <?= number_format($total_masuk - $total_keluar, 0, ',', '.') ?></div>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-database fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data transaksi</h5>
                            <p class="text-muted">Tidak ada transaksi pada periode yang dipilih</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>