<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>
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

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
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

        /* Currency */
        .currency {
            font-family: 'Courier New', monospace;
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

        /* Footer */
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

        /* PRINT STYLING */
        @media print {
            body {
                font-size: 11px;
            }
            
            table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <img src="data:image/jpeg;base64,<?= base64_encode(file_get_contents(FCPATH . 'assets/img/ars.jpg')) ?>" class="logo">
        <div class="company-name">ARS STORE</div>
        <div class="report-title">LAPORAN PENJUALAN BARANG</div>
        <div class="report-period">
            <?php 
            if($jenis == 'perbulan' && isset($bulan) && isset($tahun)):
                echo 'Periode: ' . date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun));
            elseif($jenis == 'perbarang' && isset($barangInfo)):
                echo 'Laporan per Barang';
            else:
                echo 'Laporan Keseluruhan';
            endif;
            ?>
        </div>
        <div class="report-date">
            Dicetak pada: <?= $tanggal ?>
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
                        <?= $jenis == 'keseluruhan' ? 'Keseluruhan' : 
                           ($jenis == 'perbulan' ? 'Per Bulan' : 'Per Barang') ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Periode:</span>
                    <span class="info-value">
                        <?php if($jenis == 'perbulan' && isset($bulan) && isset($tahun)): ?>
                            <strong class="text-success">
                                <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?>
                            </strong>
                        <?php else: ?>
                            <strong>Semua Periode</strong>
                        <?php endif; ?>
                    </span>
                </div>
                <?php if($jenis == 'perbarang' && isset($barangInfo)): ?>
                <div class="info-row">
                    <span class="info-label">Kode Barang:</span>
                    <span class="info-value">
                        <span class="badge badge-info"><?= $barangInfo['kode_barang'] ?></span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Barang:</span>
                    <span class="info-value"><?= $barangInfo['nama_barang'] ?></span>
                </div>
                <?php endif; ?>
                <div class="info-row">
                    <span class="info-label">Total Transaksi:</span>
                    <span class="info-value">
                        <span class="badge badge-success"><?= !empty($penjualan) ? count($penjualan) : 0 ?> transaksi</span>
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
                    <span class="info-value">Jl Bahagia no.20, Jakarta</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Telepon:</span>
                    <span class="info-value">0811111111</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Data:</span>
                    <span class="info-value">
                        <?= !empty($penjualan) ? count($penjualan) . ' penjualan' : 'Tidak ada data' ?>
                    </span>
                </div>
                <?php if($jenis == 'perbarang' && isset($barangInfo)): ?>
                <div class="info-row">
                    <span class="info-label">Kategori:</span>
                    <span class="info-value"><?= $barangInfo['kategori'] ?? '-' ?></span>
                </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
    
    <!-- RINGKASAN PENJUALAN -->
    <?php if(!empty($penjualan)): ?>
        <div class="summary-box">
            <div class="summary-title">Ringkasan Penjualan</div>
            
            <div class="summary-item">
                <span>Jumlah Transaksi</span>
                <span class="currency"><?= count($penjualan) ?> transaksi</span>
            </div>
            
            <div class="summary-item">
                <span>Total Quantity Terjual</span>
                <span class="currency"><?= number_format($totalQty, 0, ',', '.') ?> pcs</span>
            </div>
            
            <div class="summary-item">
                <span>Rata-rata per Transaksi</span>
                <span class="currency">
                    <?= count($penjualan) > 0 ? 'Rp ' . number_format($totalPenjualan / count($penjualan), 0, ',', '.') : 'Rp 0' ?>
                </span>
            </div>
            
            <div class="summary-total">
                <table width="100%">
                    <tr>
                        <td><strong>TOTAL PENJUALAN</strong></td>
                        <td align="right" class="currency">
                            <strong>Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- TABEL DATA PENJUALAN -->
    <table>
        <thead>
            <tr>
                <th width="30" class="text-center">No</th>
                <th width="80">Tanggal</th>
                <th width="80">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="80">Kategori</th>
                <th width="50" class="text-center">Qty</th>
                <th width="80" class="text-right">Harga Jual</th>
                <th width="90" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($penjualan)): ?>
                <?php $no = 1; ?>
                <?php foreach($penjualan as $item): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                        <td>
                            <span style="background: #e3f2fd; padding: 3px 8px; border-radius: 4px; font-weight: 500;">
                                <?= $item['kode_barang'] ?>
                            </span>
                        </td>
                        <td><?= $item['nama_barang'] ?></td>
                        <td><?= $item['kategori'] ?></td>
                        <td class="text-center">
                            <span style="background: #e8f5e9; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                <?= number_format($item['qty'], 0, ',', '.') ?>
                            </span>
                        </td>
                        <td class="text-right currency">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                        <td class="text-right currency" style="font-weight: bold; color: #28a745;">
                            Rp <?= number_format($item['total'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data penjualan</em>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        
        <?php if(!empty($penjualan)): ?>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>TOTAL KESELURUHAN:</strong></td>
                <td></td>
                <td class="text-center"><strong><?= number_format($totalQty, 0, ',', '.') ?> pcs</strong></td>
                <td></td>
                <td class="text-right"><strong class="currency">Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
    
    <!-- CATATAN PENTING -->
    <div class="notes">
        <div class="notes-title">Catatan Penting:</div>
        <ul class="notes-list">
            <li>Laporan ini mencakup data penjualan barang pada periode yang ditentukan</li>
            <li>Total dihitung berdasarkan harga jual dikalikan dengan quantity terjual</li>
            <li>Data penjualan digunakan untuk analisis pendapatan dan perencanaan stok</li>
            <li>Laporan valid hingga tanggal cetak: <?= date('d F Y, H:i:s') ?></li>
        </ul>
    </div>
    
    <!-- FOOTER -->
    <div class="footer">
        Halaman 1/1 • Dicetak oleh Admin • <?= date('d/m/Y H:i:s') ?>
    </div>

    <!-- TOMBOL PRINT (hanya tampil di browser) -->
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" class="btn-print" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Cetak Laporan
        </button>
        <button onclick="window.close()" class="btn-close" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

<script>
    // Auto print jika diinginkan
    // window.onload = function() {
    //     window.print();
    // }
</script>
</body>
</html>