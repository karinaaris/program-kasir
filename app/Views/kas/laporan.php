<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Laporan Kas Tahunan</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-chart-line me-2"></i> Laporan Kas Tahunan
                </h2>
                <div>
                    <a href="<?= base_url('kas') ?>" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>

            <!-- FILTER TAHUN -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('kas/laporan') ?>" class="row">
                        <div class="col-md-3">
                            <label for="tahun" class="form-label">Pilih Tahun</label>
                            <select name="tahun" class="form-select" onchange="this.form.submit()">
                                <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                    <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>>
                                        <?= $i ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-sign-in-alt me-2"></i>Total Masuk <?= $tahun ?>
                            </h5>
                            <h3 class="card-text">
                                Rp <?= number_format($total_masuk_tahunan, 0, ',', '.') ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-sign-out-alt me-2"></i>Total Keluar <?= $tahun ?>
                            </h5>
                            <h3 class="card-text">
                                Rp <?= number_format($total_keluar_tahunan, 0, ',', '.') ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-wallet me-2"></i>Saldo Akhir <?= $tahun ?>
                            </h5>
                            <h3 class="card-text">
                                Rp <?= number_format($saldo_tahunan, 0, ',', '.') ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLE STATISTIK -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-info">
                                <tr>
                                    <th style="color:black; font-weight:bold;">Bulan</th>
                                    <th style="color:black; font-weight:bold;">Kas Masuk</th>
                                    <th style="color:black; font-weight:bold;">Kas Keluar</th>
                                    <th style="color:black; font-weight:bold;">Saldo Bulanan</th>
                                    <th style="color:black; font-weight:bold;">Saldo Kumulatif</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php 
                                $saldoKumulatif = 0;
                                $bulanIndonesia = [
                                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                ];
                                
                                if(!empty($statistik) && is_array($statistik)):
                                    foreach($statistik as $item): 
                                        $bulan = substr($item['bulan'], 5, 2);
                                        $saldoBulanan = $item['total_masuk'] - $item['total_keluar'];
                                        $saldoKumulatif += $saldoBulanan;
                                ?>
                                    <tr>
                                        <td style="color:black;" class="fw-bold"><?= $bulanIndonesia[$bulan] . ' ' . substr($item['bulan'], 0, 4) ?></td>
                                        <td class="text-success">
                                            Rp <?= number_format($item['total_masuk'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-danger">
                                            Rp <?= number_format($item['total_keluar'], 0, ',', '.') ?>
                                        </td>
                                        <td class="<?= $saldoBulanan >= 0 ? 'text-success' : 'text-danger' ?> fw-bold">
                                            Rp <?= number_format($saldoBulanan, 0, ',', '.') ?>
                                        </td>
                                        <td class="<?= $saldoKumulatif >= 0 ? 'text-primary' : 'text-danger' ?> fw-bold">
                                            Rp <?= number_format($saldoKumulatif, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-chart-bar fa-2x mb-3 d-block"></i>
                                            Tidak ada data statistik untuk tahun <?= $tahun ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                            <!-- TOTAL TAHUNAN -->
                            <?php if(!empty($statistik) && is_array($statistik)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td style="color:black; font-weight:bold;">Total <?= $tahun ?></td>
                                    <td class="text-success">
                                        Rp <?= number_format($total_masuk_tahunan, 0, ',', '.') ?>
                                    </td>
                                    <td class="text-danger">
                                        Rp <?= number_format($total_keluar_tahunan, 0, ',', '.') ?>
                                    </td>
                                    <td class="<?= $saldo_tahunan >= 0 ? 'text-success' : 'text-danger' ?>">
                                        Rp <?= number_format($saldo_tahunan, 0, ',', '.') ?>
                                    </td>
                                    <td class="<?= $saldoKumulatif >= 0 ? 'text-primary' : 'text-danger' ?>">
                                        Rp <?= number_format($saldoKumulatif, 0, ',', '.') ?>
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
</div>

<?= $this->endSection() ?>