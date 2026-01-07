<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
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
        .header h1 {
            margin: 0;
            color: #333;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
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
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        .total-row {
            font-weight: bold;
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA TRANSAKSI</h1>
        <h3>UTS GANJIL - SISTEM TRANSAKSI</h3>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> <?= $tanggal_cetak ?></p>
        <p><strong>Jumlah Data:</strong> <?= count($transaksi) ?> transaksi</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Seri</th>
                <th class="text-right">Harga Produksi</th>
                <th class="text-right">Keuntungan</th>
                <th class="text-right">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $totalProduksi = 0;
            $totalKeuntungan = 0;
            $totalJual = 0;
            ?>
            <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksi as $item): ?>
                    <?php 
                    $totalProduksi += $item['harga_produksi'];
                    $totalKeuntungan += $item['keuntungan'];
                    $totalJual += $item['harga_jual'];
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= $item['kode_barang'] ?></td>
                        <td><?= $item['nama_barang'] ?></td>
                        <td><?= $item['seri'] ?></td>
                        <td class="text-right">Rp <?= number_format($item['harga_produksi'], 2, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item['keuntungan'], 2, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item['harga_jual'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="4" class="text-center"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($totalProduksi, 2, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($totalKeuntungan, 2, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($totalJual, 2, ',', '.') ?></strong></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: Sistem UTS Ganjil</p>
        <p>© <?= date('Y') ?> - All Rights Reserved</p>
    </div>
</body>
</html>