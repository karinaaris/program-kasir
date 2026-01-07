<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Laporan Pembelian') ?></title>

    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        /* Reset margin dan padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #333;
        }

        /* Header - lebih kompak untuk landscape */
        .header {
            position: relative;
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #b0d3f7ff;
        }

        .logo {
            display: block;
            margin: 0 auto 5px auto;
            width: 60px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            margin-bottom: 3px;
        }

        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #000;
            margin-bottom: 3px;
        }

        .report-period {
            font-size: 11px;
            color: #000;
            margin-bottom: 3px;
        }

        .report-date {
            font-size: 10px;
            color: #000;
        }

        /* Layout Horizontal untuk Info */
        .info-horizontal {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .info-card {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
        }
        
        .info-card.supplier {
            border-left: 4px solid #007bff;
        }
        
        .info-card.toko {
            border-left: 4px solid #28a745;
        }

        .info-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 8px;
            padding-bottom: 3px;
            border-bottom: 1px solid #ddd;
            color: #2c3e50;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            padding-bottom: 2px;
            border-bottom: 1px dotted #e0e0e0;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            min-width: 120px;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        /* Summary Box - lebih kompak */
        .summary-box {
            background-color: #e8f4fc;
            border: 1px solid #b3d7ff;
            border-radius: 4px;
            padding: 8px;
            margin-bottom: 12px;
        }

        .summary-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 6px;
            padding-bottom: 3px;
            border-bottom: 1px solid #b3d7ff;
            font-size: 11px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            padding-bottom: 2px;
            border-bottom: 1px dashed #b3d7ff;
        }

        .summary-total {
            font-weight: bold;
            color: #2c3e50;
            font-size: 11px;
            background-color: #d1ecf1;
            padding: 6px;
            border-radius: 3px;
            margin-top: 4px;
        }

        /* Tabel - Lebar kolom disesuaikan untuk landscape */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9px;
        }

        th {
            background-color: #add6ffff;
            color: black;
            font-weight: bold;
            padding: 6px 4px;
            text-align: left;
            border: 1px solid #77b2eeff;
            white-space: nowrap;
        }

        td {
            padding: 5px 4px;
            border: 1px solid #ddd;
            vertical-align: middle;
            white-space: nowrap;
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
            padding: 1px 4px;
            font-size: 8px;
            font-weight: bold;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 2px;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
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
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #7f8c8d;
        }

        /* Notes - lebih ringkas */
        .notes {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 8px;
            margin-top: 10px;
            font-size: 9px;
        }

        .notes-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 4px;
            padding-bottom: 2px;
            border-bottom: 1px solid #ffeaa7;
            font-size: 10px;
        }

        .notes-list {
            padding-left: 12px;
            margin-bottom: 0;
        }

        .notes-list li {
            margin-bottom: 2px;
        }

        /* Column widths untuk landscape */
        .col-no { width: 4%; }
        .col-tanggal { width: 8%; }
        .col-supplier { width: 20%; }
        .col-kode { width: 8%; }
        .col-nama { width: 20%; }
        .col-qty { width: 6%; }
        .col-harga { width: 10%; }
        .col-total { width: 12%; }

        /* PRINT STYLING */
        @media print {
            body {
                font-size: 9px;
            }
            
            table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <div class="header">
        <img src="data:image/jpeg;base64,<?= base64_encode(file_get_contents(FCPATH . 'assets/img/ars.jpg')) ?>" class="logo">
        <div class="company-name">ARS STORE</div>
        <div class="report-title">LAPORAN PEMBELIAN BARANG</div>
        <div class="report-period">
            Periode <?= date('d F Y', strtotime($start_date)) ?>
            s/d <?= date('d F Y', strtotime($end_date)) ?>
        </div>
        <div class="report-date">
            Dicetak pada: <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
    
    <!-- INFORMASI HORIZONTAL -->
    <div class="info-horizontal">
        <!-- INFORMASI LAPORAN -->
        <div class="info-card supplier">
            <div class="info-title">Informasi Laporan</div>
            <div class="info-row">
                <span class="info-label">Jenis Laporan:</span>
                <span class="info-value">
                    <?= (!empty($kode_supplier) && !empty($supplier)) ? 'Per Supplier' : 'Semua Supplier' ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Periode:</span>
                <span class="info-value">
                    <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Total Transaksi:</span>
                <span class="info-value">
                    <span class="badge badge-info"><?= count($pembelian) ?> transaksi</span>
                </span>
            </div>
        </div>
        
        <!-- INFORMASI SUPPLIER/TOKO -->
        <div class="info-card toko">
            <div class="info-title">Informasi Supplier</div>
            <?php if (!empty($kode_supplier) && !empty($supplier)): ?>
            <div class="info-row">
                <span class="info-label">Nama Supplier:</span>
                <span class="info-value"><?= esc($supplier['nama_supplier']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kode Supplier:</span>
                <span class="info-value"><?= esc($supplier['kode_supplier']) ?></span>
            </div>
            <?php else: ?>
            <div class="info-row">
                <span class="info-label">Jumlah Supplier:</span>
                <span class="info-value">
                    <?php
                    $unique_suppliers = array_unique(array_column($pembelian, 'kode_supplier'));
                    $supplier_count = count(array_filter($unique_suppliers));
                    echo $supplier_count . ' supplier';
                    ?>
                </span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="info-label">Total Qty:</span>
                <span class="info-value"><?= $total['total_qty'] ?? 0 ?> pcs</span>
            </div>
        </div>
    </div>
    
    <!-- RINGKASAN PEMBELIAN -->
    <div class="summary-box">
        <div class="summary-title">Ringkasan Pembelian</div>
        
        <?php
        $total_qty = $total['total_qty'] ?? 0;
        $total_pembelian = $total['total_pembelian'] ?? 0;
        $transaksi_count = count($pembelian);
        ?>
        
        <div class="summary-item">
            <span>Total Transaksi</span>
            <span class="currency"><?= $transaksi_count ?> transaksi</span>
        </div>
        
        <div class="summary-item">
            <span>Total Qty Barang</span>
            <span class="currency"><?= $total_qty ?> pcs</span>
        </div>
        
        <div class="summary-item">
            <span>Rata-rata per Transaksi</span>
            <span class="currency">
                <?= $transaksi_count > 0 ? 'Rp ' . number_format($total_pembelian / $transaksi_count, 0, ',', '.') : 'Rp 0' ?>
            </span>
        </div>
        
        <div class="summary-total">
            <div style="display: flex; justify-content: space-between;">
                <span><strong>TOTAL PEMBELIAN</strong></span>
                <span class="currency"><strong>Rp <?= number_format($total_pembelian, 0, ',', '.') ?></strong></span>
            </div>
        </div>
    </div>
    
    <!-- TABEL DATA PEMBELIAN -->
    <table>
        <thead>
            <tr>
                <th class="col-no text-center">No</th>
                <th class="col-tanggal">Tanggal</th>
                <th class="col-supplier">Supplier</th>
                <th class="col-kode">Kode Barang</th>
                <th class="col-nama">Nama Barang</th>
                <th class="col-qty text-center">Qty</th>
                <th class="col-harga text-right">Harga Beli</th>
                <th class="col-total text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pembelian)): ?>
                <?php $no = 1; foreach ($pembelian as $item): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                        <td>
                            <div style="font-weight: 500;"><?= esc($item['nama_supplier'] ?? '-') ?></div>
                            <?php if (!empty($item['kode_supplier'])): ?>
                                <small style="color: #666;"><?= esc($item['kode_supplier']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="background: #e3f2fd; padding: 2px 6px; border-radius: 3px; display: inline-block;">
                                <?= esc($item['kode_barang']) ?>
                            </span>
                        </td>
                        <td><?= esc($item['nama_barang']) ?></td>
                        <td class="text-center">
                            <span style="background: #e8f5e9; padding: 2px 8px; border-radius: 10px; font-weight: bold;">
                                <?= $item['qty'] ?>
                            </span>
                        </td>
                        <td class="text-right currency">Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?></td>
                        <td class="text-right currency" style="font-weight: bold; color: #c0392b;">
                            Rp <?= number_format($item['total'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px;">
                        <em>Tidak ada data pembelian pada periode ini</em>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        
        <?php if (!empty($pembelian)): ?>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right"><strong>TOTAL KESELURUHAN:</strong></td>
                <td class="text-center"><strong><?= $total_qty ?> pcs</strong></td>
                <td></td>
                <td class="text-right"><strong class="currency">Rp <?= number_format($total_pembelian, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
    
    <!-- CATATAN PENTING -->
    <div class="notes">
        <div class="notes-title">Catatan Penting:</div>
        <ul class="notes-list">
            <li>Laporan ini mencakup data pembelian barang pada periode yang ditentukan</li>
            <li>Total dihitung berdasarkan harga beli dikalikan dengan quantity</li>
            <li>Data pembelian digunakan untuk analisis stok dan perhitungan margin</li>
            <li>Laporan valid hingga: <?= date('d/m/Y H:i:s') ?></li>
        </ul>
    </div>
    
    <!-- FOOTER -->
    <div class="footer">
        Halaman 1/1 • Dicetak oleh Admin • <?= date('d/m/Y H:i:s') ?>
    </div>

<script>
    window.onload = function () {
        window.print();
    }
</script>

</body>
</html>