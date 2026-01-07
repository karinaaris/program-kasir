<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Laporan Penjualan</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-chart-bar me-2"></i> Laporan Penjualan
                </h2>
                <div>
                    <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- CARD FILTER LAPORAN -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Laporan</h5>
                </div>
                <div class="card-body">
                    <form id="formLaporan" method="GET" action="<?= base_url('penjualan/printPdf') ?>" target="_blank">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="jenis" class="form-label">Jenis Laporan</label>
                                <select class="form-select" id="jenis" name="jenis" required>
                                    <option value="keseluruhan">Keseluruhan</option>
                                    <option value="perbulan">Per Bulan</option>
                                    <option value="perbarang">Per Barang</option>
                                </select>
                            </div>
                            
                            <!-- FILTER BULAN (akan ditampilkan jika pilih perbulan) -->
                            <div class="col-md-4 mb-3" id="filterBulan" style="display: none;">
                                <label for="bulan" class="form-label">Bulan</label>
                                <select class="form-select" id="bulan" name="bulan">
                                    <option value="1">Januari</option>
                                    <option value="2">Februari</option>
                                    <option value="3">Maret</option>
                                    <option value="4">April</option>
                                    <option value="5">Mei</option>
                                    <option value="6">Juni</option>
                                    <option value="7">Juli</option>
                                    <option value="8">Agustus</option>
                                    <option value="9">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>
                            
                            <!-- FILTER TAHUN (akan ditampilkan jika pilih perbulan) -->
                            <div class="col-md-4 mb-3" id="filterTahun" style="display: none;">
                                <label for="tahun" class="form-label">Tahun</label>
                                <select class="form-select" id="tahun" name="tahun">
                                    <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                        <option value="<?= $i ?>" <?= $i == date('Y') ? 'selected' : '' ?>>
                                            <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <!-- FILTER BARANG (akan ditampilkan jika pilih perbarang) -->
                            <div class="col-md-8 mb-3" id="filterBarang" style="display: none;">
                                <label for="kode_barang" class="form-label">Pilih Barang</label>
                                <select class="form-select" id="kode_barang" name="kode_barang">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $item): ?>
                                        <option value="<?= $item['kode_barang'] ?>">
                                            <?= $item['kode_barang'] ?> - <?= $item['nama_barang'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-1"></i>Cetak PDF
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="previewLaporan()">
                                <i class="fas fa-eye me-1"></i>Preview
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- INFORMASI -->
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle me-2"></i>Informasi Laporan</h5>
                <ul class="mb-0">
                    <li><strong>Laporan Keseluruhan:</strong> Menampilkan semua data penjualan dari awal</li>
                    <li><strong>Laporan Per Bulan:</strong> Menampilkan data penjualan berdasarkan bulan dan tahun tertentu</li>
                    <li><strong>Laporan Per Barang:</strong> Menampilkan riwayat penjualan untuk barang tertentu</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisLaporan = document.getElementById('jenis');
    const filterBulan = document.getElementById('filterBulan');
    const filterTahun = document.getElementById('filterTahun');
    const filterBarang = document.getElementById('filterBarang');
    
    // Set bulan dan tahun saat ini
    document.getElementById('bulan').value = '<?= date("n") ?>';
    
    // Event listener untuk perubahan jenis laporan
    jenisLaporan.addEventListener('change', function() {
        const jenis = this.value;
        
        // Reset semua filter
        filterBulan.style.display = 'none';
        filterTahun.style.display = 'none';
        filterBarang.style.display = 'none';
        
        // Tampilkan filter sesuai jenis
        if (jenis === 'perbulan') {
            filterBulan.style.display = 'block';
            filterTahun.style.display = 'block';
        } else if (jenis === 'perbarang') {
            filterBarang.style.display = 'block';
        }
    });
    
    // Trigger change event untuk set kondisi awal
    jenisLaporan.dispatchEvent(new Event('change'));
});

function previewLaporan() {
    const form = document.getElementById('formLaporan');
    const originalAction = form.action;
    const originalTarget = form.target;
    
    // Ubah action dan target untuk preview
    form.action = "<?= base_url('penjualan/printPdf') ?>";
    form.target = "_blank";
    
    // Submit form
    form.submit();
    
    // Kembalikan ke semula
    form.action = originalAction;
    form.target = originalTarget;
}
</script>

<?= $this->endSection() ?>