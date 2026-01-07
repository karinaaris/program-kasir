<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Laporan Pembelian</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-file-alt me-2"></i> Laporan Pembelian
                </h2>
                <a href="<?= base_url('pembelian') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- CARD FILTER -->
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-filter me-2"></i> Filter Laporan
                    </h4>
                </div>
                
                <div class="card-body">
                    <form action="<?= base_url('pembelian/generateLaporan') ?>" method="GET" target="_blank">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="start_date" 
                                       name="start_date" 
                                       value="<?= date('Y-m-01') ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="end_date" 
                                       name="end_date" 
                                       value="<?= date('Y-m-d') ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="kode_supplier" class="form-label">Supplier (Opsional)</label>
                                <select class="form-control" id="kode_supplier" name="kode_supplier">
                                    <option value="">Semua Supplier</option>
                                    <?php foreach($supplier as $sup): ?>
                                        <option value="<?= $sup['kode_supplier'] ?>">
                                            <?= $sup['kode_supplier'] ?> - <?= $sup['nama_supplier'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-eye me-1"></i> Lihat Laporan
                                    </button>
                                    <button type="submit" formaction="<?= base_url('pembelian/cetakLaporan') ?>" class="btn btn-danger">
                                        <i class="fas fa-print me-1"></i> Cetak PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- INFORMASI -->
            <div class="alert alert-info mt-4">
                <h5><i class="fas fa-info-circle me-2"></i> Petunjuk Penggunaan:</h5>
                <ul class="mb-0">
                    <li>Pilih rentang tanggal untuk melihat laporan pembelian</li>
                    <li>Filter berdasarkan supplier untuk laporan yang lebih spesifik</li>
                    <li>Klik <strong>"Lihat Laporan"</strong> untuk melihat pratinjau</li>
                    <li>Klik <strong>"Cetak PDF"</strong> untuk mencetak laporan dalam format PDF</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>