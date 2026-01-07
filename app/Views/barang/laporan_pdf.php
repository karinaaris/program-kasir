<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang - <?= $jenis == 'bulanan' && $bulan ? date('F Y', strtotime($bulan)) : 'Keseluruhan' ?></title>
    <style>
        /* Reset margin dan padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        /* Header */
        .header {
            position: relative;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #b0d3f7ff;
        }

        .logo {
            display: block;
            margin: 0 auto 8px auto;
            width: 70px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }

        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }

        .report-period {
            font-size: 12px;
            color: #000;
            margin-bottom: 5px;
        }

        .report-date {
            font-size: 11px;
            color: #000;
        }

        /* Info Container - MENGGUNAKAN TABLE UNTUK PDF */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .info-table td {
            padding: 10px;
            vertical-align: top;
            border: 1px solid #ddd;
        }
        
        .info-laporan {
            width: 50%;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        
        .info-toko {
            width: 50%;
            background-color: #f1f8ff;
            border-left: 4px solid #28a745;
        }

        .info-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
            color: #2c3e50;
        }

        .info-row {
            display: block;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px dotted #e0e0e0;
        }

        .info-label {
            display: inline-block;
            width: 100px;
            font-weight: bold;
            color: #555;
        }

        .info-value {
            display: inline-block;
            color: #333;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }

        th {
            background-color: #add6ffff;
            color: black;
            font-weight: bold;
            padding: 8px 5px;
            text-align: left;
            border: 1px solid #77b2eeff;
        }

        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        /* Row colors */
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 3px;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        /* Summary Box */
        .summary-box {
            background-color: #e8f4fc;
            border: 1px solid #b3d7ff;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
        }

        .summary-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 2px solid #b3d7ff;
            font-size: 12px;
        }

        .summary-item {
            display: block;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px dashed #b3d7ff;
        }

        .summary-item span:first-child {
            display: inline-block;
            width: 60%;
        }
        
        .summary-item span:last-child {
            display: inline-block;
            width: 40%;
            text-align: right;
        }

        .summary-total {
            font-weight: bold;
            color: #2c3e50;
            font-size: 12px;
            background-color: #d1ecf1;
            padding: 8px;
            border-radius: 3px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #7f8c8d;
        }

        /* Notes */
        .notes {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
            font-size: 10px;
        }

        .notes-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px solid #ffeaa7;
        }

        .notes-list {
            padding-left: 15px;
            margin-bottom: 0;
        }

        /* Currency */
        .currency {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        /* Negative margin */
        .negative {
            color: #dc3545;
            font-weight: bold;
        }

        .positive {
            color: #28a745;
            font-weight: bold;
        }

        /* Table Footer */
        tfoot {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        tfoot td {
            border-top: 2px solid #2c3e50;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <img src="data:image/jpeg;base64,<?= base64_encode(file_get_contents(FCPATH . 'assets/img/ars.jpg')) ?>" class="logo">
        <div class="company-name">ARS STORE</div>
        <div class="report-title">LAPORAN DATA BARANG</div>
        <div class="report-period">
            <?php if($jenis == 'bulanan' && $bulan): ?>
                Periode: <?= date('F Y', strtotime($bulan)) ?>
            <?php else: ?>
                Laporan Keseluruhan
            <?php endif; ?>
        </div>
        <div class="report-date">
            Dicetak pada: <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
    
    <!-- INFORMASI LAPORAN & INFORMASI TOKO BERJEJERAN MENGGUNAKAN TABLE -->
    <table class="info-table">
        <tr>
            <!-- INFORMASI LAPORAN (KOLOM KIRI) -->
            <td class="info-laporan">
                <div class="info-title">Informasi Laporan</div>
                <div class="info-row">
                    <span class="info-label">Jenis Laporan:</span>
                    <span class="info-value">
                        <?= $jenis == 'bulanan' ? 'Per Bulan' : 'Keseluruhan' ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Periode:</span>
                    <span class="info-value">
                        <strong class="text-success">
                            <?= $jenis == 'bulanan' && $bulan ? date('F Y', strtotime($bulan)) : 'Keseluruhan' ?>
                        </strong>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Item:</span>
                    <span class="info-value">
                        <span class="badge badge-info"><?= count($barang) ?> barang</span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Cetak:</span>
                    <span class="info-value"><?= date('d F Y, H:i:s') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Oleh:</span>
                    <span class="info-value">Admin ARS Store</span>
                </div>
            </td>
            
            <!-- INFORMASI TOKO (KOLOM KANAN) -->
            <td class="info-toko">
                <div class="info-title">Informasi Toko</div>
                <div class="info-row">
                    <span class="info-label">Nama Toko:</span>
                    <span class="info-value"><strong>ARS STORE</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat:</span>
                    <span class="info-value">Jl. Contoh No. 123, Jakarta</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Telepon:</span>
                    <span class="info-value">(021) 1234-5678</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">info@arsstore.com</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Website:</span>
                    <span class="info-value">www.arsstore.com</span>
                </div>
            </td>
        </tr>
    </table>
    
    <!-- RINGKASAN NILAI -->
    <div class="summary-box">
        <div class="summary-title">Ringkasan Nilai</div>
        
        <?php
        // Hitung total nilai
        $grandTotalBeli = 0;
        $grandTotalJual = 0;
        $grandTotalMargin = 0;
        $grandTotalStok = 0;
        
        if(!empty($barang)) {
            foreach($barang as $item) {
                $nilaiBeli = $item['harga_beli'] * $item['stok'];
                $nilaiJual = $item['harga_jual'] * $item['stok'];
                $margin = $nilaiJual - $nilaiBeli;
                
                $grandTotalBeli += $nilaiBeli;
                $grandTotalJual += $nilaiJual;
                $grandTotalMargin += $margin;
                $grandTotalStok += $item['stok'];
            }
        }
        ?>
        
        <div class="summary-item">
            <span>Total Nilai Beli (Stok)</span>
            <span class="currency">Rp <?= number_format($grandTotalBeli, 0, ',', '.') ?></span>
        </div>
        
        <div class="summary-item">
            <span>Total Nilai Jual (Stok)</span>
            <span class="currency">Rp <?= number_format($grandTotalJual, 0, ',', '.') ?></span>
        </div>
        
        <div class="summary-item">
            <span>Total Stok Keseluruhan</span>
            <span><strong class="text-primary"><?= number_format($grandTotalStok, 0, ',', '.') ?></strong> unit</span>
        </div>
        
        <div class="summary-total">
            <table width="100%">
                <tr>
                    <td><strong>TOTAL MARGIN POTENSIAL</strong></td>
                    <td align="right" class="currency <?= $grandTotalMargin < 0 ? 'negative' : 'positive' ?>">
                        <strong>Rp <?= number_format($grandTotalMargin, 0, ',', '.') ?></strong>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <!-- TABEL DATA BARANG -->
    <table>
        <thead>
            <tr>
                <th width="30" class="text-center">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th width="50" class="text-center">Stok</th>
                <th width="80" class="text-right">Harga Beli</th>
                <th width="80" class="text-right">Harga Jual</th>
                <th width="90" class="text-right">Nilai Beli</th>
                <th width="90" class="text-right">Nilai Jual</th>
                <th width="90" class="text-right">Margin</th>
                <th width="70" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($barang)): ?>
            <?php 
            $no = 1;
            $totalBeli = 0;
            $totalJual = 0;
            $totalMargin = 0;
            $totalStok = 0;
            ?>
            <?php foreach($barang as $item): ?>
                <?php 
                $nilaiBeli = $item['harga_beli'] * $item['stok'];
                $nilaiJual = $item['harga_jual'] * $item['stok'];
                $margin = $nilaiJual - $nilaiBeli;
                
                $totalBeli += $nilaiBeli;
                $totalJual += $nilaiJual;
                $totalMargin += $margin;
                $totalStok += $item['stok'];
                
                // Status stok
                if ($item['stok'] == 0) {
                    $statusStok = '<span class="badge badge-danger">Habis</span>';
                } elseif ($item['stok'] < 10) {
                    $statusStok = '<span class="badge badge-warning">Menipis</span>';
                } else {
                    $statusStok = '<span class="badge badge-success">Aman</span>';
                }
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $item['kode_barang'] ?></td>
                    <td><?= $item['nama_barang'] ?></td>
                    <td><?= $item['kategori'] ?></td>
                    <td class="text-center"><?= number_format($item['stok'], 0, ',', '.') ?></td>
                    <td class="text-right currency">Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?></td>
                    <td class="text-right currency">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                    <td class="text-right currency">Rp <?= number_format($nilaiBeli, 0, ',', '.') ?></td>
                    <td class="text-right currency">Rp <?= number_format($nilaiJual, 0, ',', '.') ?></td>
                    <td class="text-right currency <?= $margin < 0 ? 'negative' : 'positive' ?>">
                        Rp <?= number_format($margin, 0, ',', '.') ?>
                    </td>
                    <td class="text-center"><?= $statusStok ?></td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data barang untuk periode ini</em>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        
        <?php if(!empty($barang)): ?>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>TOTAL KESELURUHAN:</strong></td>
                <td class="text-center"><strong><?= number_format($totalStok, 0, ',', '.') ?></strong></td>
                <td colspan="2"></td>
                <td class="text-right"><strong class="currency">Rp <?= number_format($totalBeli, 0, ',', '.') ?></strong></td>
                <td class="text-right"><strong class="currency">Rp <?= number_format($totalJual, 0, ',', '.') ?></strong></td>
                <td class="text-right"><strong class="currency <?= $totalMargin < 0 ? 'negative' : 'positive' ?>">
                    Rp <?= number_format($totalMargin, 0, ',', '.') ?>
                </strong></td>
                <td class="text-center">
                    <span class="badge badge-info"><?= count($barang) ?> item</span>
                </td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
    
    <!-- CATATAN PENTING -->
    <div class="notes">
        <div class="notes-title">Catatan Penting:</div>
        <ul class="notes-list">
            <li>Laporan ini mencakup seluruh data barang yang tersedia dalam sistem</li>
            <li>Nilai berdasarkan harga satuan dikalikan dengan jumlah stok yang tersedia</li>
            <li>Margin potensial adalah selisih antara nilai jual dan nilai beli dari seluruh stok</li>
            <li>Status stok: 
                <span class="badge badge-success">Aman</span> (≥10), 
                <span class="badge badge-warning">Menipis</span> (1-9), 
                <span class="badge badge-danger">Habis</span> (0)
            </li>
            <li>Laporan valid hingga tanggal cetak: <?= date('d F Y, H:i:s') ?></li>
        </ul>
    </div>
    
    <!-- FOOTER -->
    <div class="footer">
        Halaman 1/1 • Dicetak oleh Admin • <?= date('d/m/Y H:i:s') ?>
    </div>
</body>
</html>