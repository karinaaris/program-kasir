<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #333; 
            padding-bottom: 10px; 
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
        }
        .table th, .table td { 
            border: 1px solid #ddd; 
            padding: 6px; 
            text-align: left; 
        }
        .table th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
        }
        .text-right { 
            text-align: right; 
        }
        .text-center { 
            text-align: center; 
        }
        .footer { 
            margin-top: 20px; 
            text-align: right; 
            font-style: italic;
            font-size: 10px;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0; padding: 0;">LAPORAN DATA BARANG</h2>
        <h4 style="margin: 5px 0; padding: 0;">Perdana Indah Jaya</h4>
        <h4 style="margin: 2px 0; padding: 0;">Jl Sudirman no 09 Pekalongan</h4>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Seri</th>
                <th>Harga Produksi</th>
                <th>Margin Keuntungan 20%</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $total_harga_produksi = 0;
            $total_margin = 0;
            $total_harga_jual = 0;
            ?>
            <?php foreach($transaksi as $t): ?>
                <?php 
                    $margin = $t['harga_produksi'] * 0.2;
                    $harga_jual = $t['harga_produksi'] + $margin;
                    
                    $total_harga_produksi += $t['harga_produksi'];
                    $total_margin += $margin;
                    $total_harga_jual += $harga_jual;
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $t['kode_barang'] ?></td>
                    <td><?= $t['nama_barang'] ?></td>
                    <td><?= $t['seri'] ?></td>
                    <td class="text-right">Rp <?= number_format($t['harga_produksi'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($margin, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($harga_jual, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            
            <?php if(!empty($transaksi)): ?>
                <tr class="total-row">
                    <td colspan="4" class="text-center"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($total_harga_produksi, 0, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($total_margin, 0, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($total_harga_jual, 0, ',', '.') ?></strong></td>
                </tr>
            <?php endif; ?>
            
            <?php if(empty($transaksi)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data Barang</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <p>Total Data: <?= count($transaksi) ?> barang</p>
    </div>
</body>
</html>