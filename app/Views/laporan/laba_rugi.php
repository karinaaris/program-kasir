<?php
// app/Views/laporan/laba_rugi.php
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title><?= $title ?> - Sistem Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-primary mb-1">
                        <i class="fas fa-chart-line me-2"></i><?= $title ?>
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('kas') ?>">Kas</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= $title ?></li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <div>
                        <a href="<?= base_url('laporan/laba-rugi') ?>" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        
                        <!-- Link PDF tanpa parameter filter -->
                        <a href="<?= base_url('laporan/cetak-laba-rugi-pdf') ?>" class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i>Cetak PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- FILTER FORM -->
            <div class="card border-warning mb-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Filter Periode
                    </h5>
                </div>
                <div class="card-body">
                    <!-- PERBAIKI ACTION: gunakan dash format -->
                    <form method="GET" action="<?= base_url('laporan/laba-rugi') ?>">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tahun" class="form-label">Tahun</label>
                                <select name="tahun" class="form-select" required>
                                    <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                        <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>>
                                            <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="bulan" class="form-label">Bulan</label>
                                <select name="bulan" class="form-select">
                                    <option value="all" <?= $bulan == 'all' ? 'selected' : '' ?>>
                                        Semua Bulan (Tahunan)
                                    </option>
                                    <?php 
                                    $bulanList = [
                                        '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
                                        '4' => 'April', '5' => 'Mei', '6' => 'Juni',
                                        '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
                                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                    ];
                                    foreach($bulanList as $key => $nama): 
                                    ?>
                                        <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>>
                                            <?= $nama ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div>
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-filter me-1"></i>Filter
                                    </button>
                                    <!-- PERBAIKI LINK RESET -->
                                    <a href="<?= base_url('laporan/laba-rugi') ?>" class="btn btn-outline-secondary">
                                        <i class="fas fa-redo me-1"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- INFORMASI PERIODE YANG DIFILTER -->
            <div class="alert alert-info mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-calendar-alt me-2"></i>
                        <strong>Periode Laporan:</strong> 
                        <?php if($bulan == 'all'): ?>
                            <span class="text-primary">Tahun <?= $tahun ?></span>
                        <?php else: ?>
                            <span class="text-primary"><?= $nama_bulan ?> <?= $tahun ?></span>
                        <?php endif; ?>
                        
                        <span class="ms-3">
                            <i class="fas fa-chart-bar me-1"></i>
                            <strong>Statistik:</strong>
                            <span class="badge bg-success"><?= $transaksi_masuk ?> Masuk</span>
                            <span class="badge bg-danger"><?= $transaksi_keluar ?> Keluar</span>
                            <span class="badge bg-info"><?= $total_transaksi ?> Total</span>
                        </span>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Tanggal: <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- TAMBAHKAN PESAN JIKA TIDAK ADA DATA -->
            <?php if(empty($data_kas)): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Tidak ada data transaksi untuk periode 
                <strong>
                    <?= $bulan == 'all' ? 'Tahun ' . $tahun : $nama_bulan . ' ' . $tahun ?>
                </strong>
            </div>
            <?php endif; ?>

            <!-- SUMMARY CARDS -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-start border-success border-5 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs fw-bold text-success text-uppercase">
                                        Total Pendapatan
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-success">
                                        Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="text-success">
                                    <i class="fas fa-money-bill-wave fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-start border-danger border-5 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs fw-bold text-danger text-uppercase">
                                        Total Beban
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-danger">
                                        Rp <?= number_format($total_beban, 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="text-danger">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-start border-info border-5 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs fw-bold text-info text-uppercase">
                                        Laba Kotor
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-info">
                                        Rp <?= number_format($pendapatan_penjualan - $beban_pembelian, 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="text-info">
                                    <i class="fas fa-chart-bar fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-start <?= $laba_bersih >= 0 ? 'border-primary' : 'border-warning' ?> border-5 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs fw-bold <?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?> text-uppercase">
                                        Laba/Rugi Bersih
                                    </div>
                                    <div class="h4 mb-0 fw-bold <?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?>">
                                        Rp <?= number_format($laba_bersih, 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="<?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?>">
                                    <i class="fas fa-balance-scale fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LAPORAN LABA RUGI DETAIL -->
            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-file-invoice-dollar me-2"></i>Rincian Laba Rugi
                        </h5>
                        <span class="text-info">
                            <?= $nama_bulan ? $nama_bulan . ' ' . $tahun : 'Tahun ' . $tahun ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- PENDAPATAN -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-arrow-down me-2"></i>PENDAPATAN
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="70%">Pendapatan Penjualan</td>
                                                <td width="30%" class="text-end text-success fw-bold">
                                                    Rp <?= number_format($pendapatan_penjualan, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Pendapatan Lainnya</td>
                                                <td class="text-end text-success">
                                                    Rp <?= number_format($pendapatan_lainnya, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="fw-bold">Total Pendapatan</td>
                                                <td class="text-end fw-bold border-top">
                                                    Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BEBAN -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-arrow-up me-2"></i>BEBAN
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="70%">Beban Pembelian</td>
                                                <td width="30%" class="text-end text-danger fw-bold">
                                                    Rp <?= number_format($beban_pembelian, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Beban Operasional</td>
                                                <td class="text-end text-danger">
                                                    Rp <?= number_format($beban_operasional, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Beban Lainnya</td>
                                                <td class="text-end text-danger">
                                                    Rp <?= number_format($beban_lainnya, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="fw-bold">Total Beban</td>
                                                <td class="text-end fw-bold border-top">
                                                    Rp <?= number_format($total_beban, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LABA RUGI BERSIH -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card <?= $laba_bersih >= 0 ? 'border-primary' : 'border-warning' ?>">
                                <div class="card-header <?= $laba_bersih >= 0 ? 'bg-primary' : 'bg-warning' ?> text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-calculator me-2"></i>
                                        <?= $laba_bersih >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' ?>
                                    </h6>
                                </div>
                                <div class="card-body text-center">
                                    <h2 class="<?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?>">
                                        Rp <?= number_format(abs($laba_bersih), 0, ',', '.') ?>
                                    </h2>
                                    <p class="mb-0">
                                        <span class="badge <?= $laba_bersih >= 0 ? 'bg-success text-white' : 'bg-danger text-white' ?>">
                                            <?= $laba_bersih >= 0 ? 'LABA' : 'RUGI' ?>
                                        </span>
                                        <small class="text-muted ms-2">
                                            (Pendapatan - Beban)
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GRAFIK MINI (OPTIONAL) -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-pie me-2"></i>Distribusi
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 text-center">
                                            <div class="text-success">
                                                <i class="fas fa-money-bill-wave fa-3x mb-2"></i>
                                                <div class="h5"><?= number_format(($total_pendapatan > 0 ? $total_pendapatan : 1), 0, ',', '.') ?></div>
                                                <div class="text-muted">Total Pendapatan</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="text-danger">
                                                <i class="fas fa-shopping-cart fa-3x mb-2"></i>
                                                <div class="h5"><?= number_format($total_beban, 0, ',', '.') ?></div>
                                                <div class="text-muted">Total Beban</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="<?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?>">
                                                <i class="fas fa-balance-scale fa-3x mb-2"></i>
                                                <div class="h5"><?= number_format(abs($laba_bersih), 0, ',', '.') ?></div>
                                                <div class="text-muted"><?= $laba_bersih >= 0 ? 'Laba' : 'Rugi' ?> Bersih</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK TAMBAHAN -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Statistik
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="border rounded p-3">
                                        <div class="text-success h4">
                                            <?= count(array_filter($data_kas, function($item) { 
                                                return $item['jenis'] == 'Masuk'; 
                                            })) ?>
                                        </div>
                                        <div class="text-muted">Transaksi Masuk</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3">
                                        <div class="text-danger h4">
                                            <?= count(array_filter($data_kas, function($item) { 
                                                return $item['jenis'] == 'Keluar'; 
                                            })) ?>
                                        </div>
                                        <div class="text-muted">Transaksi Keluar</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3">
                                        <div class="text-info h4">
                                            <?= count($data_kas) ?>
                                        </div>
                                        <div class="text-muted">Total Transaksi</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3">
                                        <div class="<?= $laba_bersih >= 0 ? 'text-primary' : 'text-warning' ?> h4">
                                            <?= $laba_bersih >= 0 ? number_format(($total_pendapatan > 0 ? ($laba_bersih / $total_pendapatan) * 100 : 0), 1) : '0.0' ?>%
                                        </div>
                                        <div class="text-muted">Margin <?= $laba_bersih >= 0 ? 'Laba' : 'Rugi' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Auto refresh data setiap 60 detik
    setInterval(function() {
        window.location.reload();
    }, 60000);
</script>
<?= $this->endSection() ?>