<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #2c3e50;
        }
        
        .header-logo {
            display: block;
            margin: 0 auto 8px auto;
            width: 70px;
            height: auto;
        }
        
        .header h2 {
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-size: 16px;
        }
        
        .header p {
            margin: 3px 0;
            font-size: 11px;
            color: #555;
        }
        
        /* Info Box dalam satu baris vertikal */
        .info-container {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #dee2e6;
        }
        
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .info-value {
            font-weight: bold;
        }
        
        .masuk-value {
            color: #28a745;
        }
        
        .keluar-value {
            color: #dc3545;
        }
        
        .saldo-value {
            color: #007bff;
            font-size: 13px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 6px 5px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .total {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .status-masuk {
            color: #28a745;
            font-weight: bold;
            background-color: #d4edda;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
        }
        
        .status-keluar {
            color: #dc3545;
            font-weight: bold;
            background-color: #f8d7da;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        
        /* Column widths untuk portrait */
        .col-no { width: 5%; }
        .col-tanggal { width: 12%; }
        .col-keterangan { width: 40%; }
        .col-jenis { width: 10%; }
        .col-jumlah { width: 18%; }
        
        /* Responsif untuk cetak */
        @media print {
            body {
                font-size: 10px;
            }
            
            .header-logo {
                width: 60px;
            }
            
            table {
                font-size: 9px;
            }
            
            th, td {
                padding: 5px 4px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <!-- Logo ARS Store -->
        <img src="data:image/jpeg;base64,<?= base64_encode(file_get_contents(FCPATH . 'assets/img/ars.jpg')) ?>" 
             class="header-logo" 
             alt="ARS Store Logo">
        
        <h2>LAPORAN KAS ARS STORE</h2>
        <p>Jl Bahagia no.20 no.telp : 0811111111</p>
        <p>Tanggal Cetak: <?= $tanggal ?></p>
        <?php if($start_date || $end_date): ?>
            <p>Periode: <?= $start_date ?> s/d <?= $end_date ?></p>
        <?php endif; ?>
        <?php if($jenis): ?>
            <p>Jenis: <?= $jenis ?></p>
        <?php endif; ?>
    </div>
    
    <!-- Info Box dalam vertikal untuk menghemat ruang -->
    <div class="info-container">
        <div class="info-row">
            <span class="info-label">Total Kas Masuk:</span>
            <span class="info-value masuk-value">Rp <?= number_format($total_masuk, 0, ',', '.') ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Kas Keluar:</span>
            <span class="info-value keluar-value">Rp <?= number_format($total_keluar, 0, ',', '.') ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Saldo Kas:</span>
            <span class="info-value saldo-value">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></span>
        </div>
    </div>
    
    <!-- Tabel data kas -->
    <table>
        <thead>
            <tr>
                <th class="col-no text-center">No</th>
                <th class="col-tanggal">Tanggal</th>
                <th class="col-keterangan">Keterangan</th>
                <th class="col-jenis text-center">Jenis</th>
                <th class="col-jumlah text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php if(!empty($kas) && is_array($kas)): ?>
                <?php foreach($kas as $item): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($item['keterangan']) ?></td>
                        <td class="text-center">
                            <?php if($item['jenis'] == 'Masuk'): ?>
                                <span class="status-masuk"><?= $item['jenis'] ?></span>
                            <?php else: ?>
                                <span class="status-keluar"><?= $item['jenis'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right">Rp <?= number_format($item['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi kas</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot class="total">
            <tr>
                <td colspan="4" class="text-right">Total Kas Masuk:</td>
                <td class="text-right masuk-value">Rp <?= number_format($total_masuk, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Total Kas Keluar:</td>
                <td class="text-right keluar-value">Rp <?= number_format($total_keluar, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Saldo Kas:</td>
                <td class="text-right saldo-value">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh Sistem pada <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <script>
        // Auto print
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>