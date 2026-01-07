<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-money-bill-wave me-2"></i> Data Kas
                </h2>
                <div>
                    <a href="<?= base_url('kas/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i>Tambah Transaksi
                    </a>
                    <a href="<?= base_url('kas/laporan') ?>" class="btn btn-info me-2">
                        <i class="fas fa-chart-line me-1"></i>Laporan Tahunan
                    </a>
                    <a href="<?= base_url('kas/printPdf') ?>" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i>Print PDF
                    </a>
                </div>
            </div>

           <!-- SUMMARY CARDS -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-sign-in-alt me-2"></i>Kas Masuk
                </h5>
                <h3 class="card-text">
                    Rp <?= number_format($total_masuk, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-sign-out-alt me-2"></i>Kas Keluar
                </h5>
                <h3 class="card-text">
                    Rp <?= number_format($total_keluar, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-shopping-cart me-2"></i>Penjualan
                </h5>
                <h3 class="card-text">
                    Rp <?= number_format($total_penjualan, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-wallet me-2"></i>Saldo Kas
                </h5>
                <h3 class="card-text">
                    Rp <?= number_format($saldo_kas, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>
</div>

            <!-- FILTER FORM -->
<div class="card border-warning mb-4">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filter Data
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('kas') ?>">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Cari Keterangan</label>
                    <input type="text" name="search" class="form-control" 
                        placeholder="Cari keterangan..."
                        value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="start_date" class="form-label">Tanggal Awal</label>
                    <input type="date" name="start_date" class="form-control" 
                        value="<?= $start_date ?? '' ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" 
                        value="<?= $end_date ?? '' ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="jenis" class="form-label">Jenis</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua</option>
                        <option value="Masuk" <?= ($jenis ?? '') == 'Masuk' ? 'selected' : '' ?>>Masuk</option>
                        <option value="Keluar" <?= ($jenis ?? '') == 'Keluar' ? 'selected' : '' ?>>Keluar</option>
                    </select>
                </div>
                <!-- TAMBAHKAN FILTER SUMBER -->
                <div class="col-md-2 mb-3">
                    <label for="sumber" class="form-label">Sumber</label>
                    <select name="sumber" class="form-select">
                        <option value="">Semua</option>
                        <option value="penjualan" <?= ($sumber ?? '') == 'penjualan' ? 'selected' : '' ?>>Penjualan</option>
                        <option value="pembelian" <?= ($sumber ?? '') == 'pembelian' ? 'selected' : '' ?>>Pembelian</option>
                        <option value="lainnya" <?= ($sumber ?? '') == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                </div>
                <div class="col-md-1 mb-3 d-flex align-items-end">
                    <div>
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <div>
                        <a href="<?= base_url('kas') ?>" class="btn btn-secondary">
                            <i class="fas fa-redo me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </div>
        </form>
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

            <!-- TABLE -->
            <div class="card border-primary">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-info">
                                <tr>
                                    <th style="color:black; font-weight:bold;"width="5%">No</th>
                                    <th style="color:black; font-weight:bold;">Tanggal</th>
                                    <th style="color:black; font-weight:bold;">Keterangan</th>
                                    <th style="color:black; font-weight:bold;">Jenis</th>
                                    <th style="color:black; font-weight:bold;">Jumlah</th>
                                    <th style="color:black; font-weight:bold;" width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $no = 1; ?>
                                <?php if(!empty($kas) && is_array($kas)): ?>
                                    <?php foreach($kas as $item): ?>
                                        <tr>
                                            <td style="color:black"><?= $no++ ?></td>
                                            <td style="color:black"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                            <td style="color:black"><?= htmlspecialchars($item['keterangan']) ?></td>
                                            <td>
                                                <?php if($item['jenis'] == 'Masuk'): ?>
                                                    <span class="text-success"><?= $item['jenis'] ?></span>
                                                <?php else: ?>
                                                    <span class="text-danger"><?= $item['jenis'] ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="color:black" class="<?= $item['jenis'] == 'Masuk' ? 'text-success fw-bold' : 'text-danger fw-bold' ?>">
                                                Rp <?= number_format($item['jumlah'], 0, ',', '.') ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= base_url('kas/edit/' . $item['id_kas']) ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?= base_url('kas/delete/' . $item['id_kas']) ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-money-bill-wave fa-2x mb-3 d-block"></i>
                                            Tidak ada data transaksi kas
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                            <!-- TOTAL -->
                            <?php if(!empty($kas) && is_array($kas)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td style="color:black; font-weight:bold;" colspan="3" class="text-end">Total :</td>
                                    <td>Masuk: <span class="text-success"><?= count(array_filter($kas, function($item) { return $item['jenis'] == 'Masuk'; })) ?></span><br>
                                        Keluar: <span class="text-danger"><?= count(array_filter($kas, function($item) { return $item['jenis'] == 'Keluar'; })) ?></span>
                                    </td>
                                    <td colspan="2">
                                        Masuk: <span class="text-success">Rp <?= number_format($total_masuk, 0, ',', '.') ?></span><br>
                                        Keluar: <span class="text-danger">Rp <?= number_format($total_keluar, 0, ',', '.') ?></span><br>
                                        Saldo: <span class="text-primary">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></span>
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