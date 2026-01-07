<?php
// app/Controllers/LaporanController.php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KasModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanController extends BaseController
{
    protected $kasModel;

    public function __construct()
    {
        $this->kasModel = new KasModel();
    }

    public function labaRugi()
{
    // Ambil parameter filter dari GET request
    $request = service('request');
    $tahun = $request->getGet('tahun') ?: date('Y');
    $bulan = $request->getGet('bulan') ?: 'all';
    
    // Validasi input
    if (!is_numeric($tahun) || $tahun < 2000 || $tahun > 2100) {
        $tahun = date('Y');
    }
    
    if ($bulan != 'all' && (!is_numeric($bulan) || $bulan < 1 || $bulan > 12)) {
        $bulan = 'all';
    }
    
    // Hitung data laba rugi berdasarkan filter
    $data = $this->hitungLabaRugi($tahun, $bulan);
    
    // Hitung statistik tambahan
    $total_transaksi = count($data['data_kas']);
    $transaksi_masuk = count(array_filter($data['data_kas'], function($item) {
        return $item['jenis'] == 'Masuk';
    }));
    $transaksi_keluar = count(array_filter($data['data_kas'], function($item) {
        return $item['jenis'] == 'Keluar';
    }));
    
    // Data untuk view
    $viewData = [
        'title' => 'Laporan Laba Rugi',
        'tahun' => $tahun,
        'bulan' => $bulan,
        'pendapatan_penjualan' => $data['pendapatan_penjualan'],
        'pendapatan_lainnya' => $data['pendapatan_lainnya'],
        'beban_pembelian' => $data['beban_pembelian'],
        'beban_operasional' => $data['beban_operasional'],
        'beban_lainnya' => $data['beban_lainnya'],
        'total_pendapatan' => $data['total_pendapatan'],
        'total_beban' => $data['total_beban'],
        'laba_bersih' => $data['laba_bersih'],
        'data_kas' => $data['data_kas'],
        'nama_bulan' => $this->getNamaBulan($bulan),
        'total_transaksi' => $total_transaksi,
        'transaksi_masuk' => $transaksi_masuk,
        'transaksi_keluar' => $transaksi_keluar,
        'start_date' => $this->getStartDate($tahun, $bulan),
        'end_date' => $this->getEndDate($tahun, $bulan)
    ];
    
    return view('laporan/laba_rugi', $viewData);
}

// Tambahkan method helper untuk tanggal
private function getStartDate($tahun, $bulan)
{
    if ($bulan == 'all') {
        return $tahun . '-01-01';
    } else {
        return $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01';
    }
}

private function getEndDate($tahun, $bulan)
{
    if ($bulan == 'all') {
        return $tahun . '-12-31';
    } else {
        $lastDay = date('t', strtotime($tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01'));
        return $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . $lastDay;
    }
}

    // Method untuk PREVIEW PDF di browser (tidak langsung download)
    public function cetakLabaRugiPdf()
    {
        // Ambil parameter filter
        $request = service('request');
        $tahun = $request->getGet('tahun') ?: date('Y');
        $bulan = $request->getGet('bulan');
        
        // Hitung data laba rugi
        $data = $this->hitungLabaRugi($tahun, $bulan);
        $nama_bulan = $this->getNamaBulan($bulan);
        
        // Konfigurasi DOMPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        
        // Buat HTML untuk PDF
        $html = $this->generatePdfHtml($data, $tahun, $nama_bulan);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Output PDF untuk PREVIEW di browser
        $filename = "laporan_laba_rugi_" . ($nama_bulan ? strtolower($nama_bulan) : 'tahunan') . "_{$tahun}.pdf";
        
        // Ubah "Attachment" menjadi FALSE untuk preview di browser
        $dompdf->stream($filename, [
            "Attachment" => false  // FALSE = tampilkan di browser, TRUE = langsung download
        ]);
    }

    // Method baru untuk DOWNLOAD langsung (opsional)
    public function downloadLabaRugiPdf()
    {
        // Ambil parameter filter
        $request = service('request');
        $tahun = $request->getGet('tahun') ?: date('Y');
        $bulan = $request->getGet('bulan');
        
        // Hitung data laba rugi
        $data = $this->hitungLabaRugi($tahun, $bulan);
        $nama_bulan = $this->getNamaBulan($bulan);
        
        // Konfigurasi DOMPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        
        // Buat HTML untuk PDF
        $html = $this->generatePdfHtml($data, $tahun, $nama_bulan);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Output PDF untuk DOWNLOAD langsung
        $filename = "laporan_laba_rugi_" . ($nama_bulan ? strtolower($nama_bulan) : 'tahunan') . "_{$tahun}.pdf";
        
        // "Attachment" => TRUE untuk download langsung
        $dompdf->stream($filename, [
            "Attachment" => true
        ]);
    }

    private function hitungLabaRugi($tahun, $bulan = 'all')
{
    // Query dengan filter
    $query = $this->kasModel->select('*');
    
    // Filter tahun
    $query->where('YEAR(tanggal)', $tahun);
    
    // Filter bulan jika dipilih
    if ($bulan && $bulan != 'all') {
        $query->where('MONTH(tanggal)', $bulan);
    }
    
    // Urutkan berdasarkan tanggal
    $data_kas = $query->orderBy('tanggal', 'ASC')->findAll();
    
    // Inisialisasi variabel
    $pendapatan_penjualan = 0;
    $pendapatan_lainnya = 0;
    $beban_pembelian = 0;
    $beban_operasional = 0;
    $beban_lainnya = 0;
    
    // Klasifikasi transaksi
    foreach($data_kas as $item) {
        if($item['jenis'] == 'Masuk') {
            if($this->isPendapatanPenjualan($item)) {
                $pendapatan_penjualan += $item['jumlah'];
            } else {
                $pendapatan_lainnya += $item['jumlah'];
            }
        } else {
            if($this->isBebanPembelian($item)) {
                $beban_pembelian += $item['jumlah'];
            } elseif($this->isBebanOperasional($item)) {
                $beban_operasional += $item['jumlah'];
            } else {
                $beban_lainnya += $item['jumlah'];
            }
        }
    }
    
    $total_pendapatan = $pendapatan_penjualan + $pendapatan_lainnya;
    $total_beban = $beban_pembelian + $beban_operasional + $beban_lainnya;
    $laba_bersih = $total_pendapatan - $total_beban;
    
    return [
        'pendapatan_penjualan' => $pendapatan_penjualan,
        'pendapatan_lainnya' => $pendapatan_lainnya,
        'beban_pembelian' => $beban_pembelian,
        'beban_operasional' => $beban_operasional,
        'beban_lainnya' => $beban_lainnya,
        'total_pendapatan' => $total_pendapatan,
        'total_beban' => $total_beban,
        'laba_bersih' => $laba_bersih,
        'data_kas' => $data_kas
    ];
}

    // Method untuk menentukan apakah transaksi adalah pendapatan penjualan
    private function isPendapatanPenjualan($transaksi)
    {
        // Cek kolom sumber jika ada
        if(isset($transaksi['sumber']) && $transaksi['sumber'] == 'penjualan') {
            return true;
        }
        
        // Cek kata kunci dalam keterangan
        $keterangan = strtolower($transaksi['keterangan']);
        $kataKunciPenjualan = ['jual', 'penjualan', 'sale', 'invoice', 'faktur'];
        
        foreach($kataKunciPenjualan as $kata) {
            if(strpos($keterangan, $kata) !== false) {
                return true;
            }
        }
        
        return false;
    }

    // Method untuk menentukan apakah transaksi adalah beban pembelian
    private function isBebanPembelian($transaksi)
    {
        // Cek kolom sumber jika ada
        if(isset($transaksi['sumber']) && $transaksi['sumber'] == 'pembelian') {
            return true;
        }
        
        // Cek kata kunci dalam keterangan
        $keterangan = strtolower($transaksi['keterangan']);
        $kataKunciPembelian = ['beli', 'pembelian', 'purchase', 'bahan baku', 'material'];
        
        foreach($kataKunciPembelian as $kata) {
            if(strpos($keterangan, $kata) !== false) {
                return true;
            }
        }
        
        return false;
    }

    // Method untuk menentukan apakah transaksi adalah beban operasional
    private function isBebanOperasional($transaksi)
    {
        $keterangan = strtolower($transaksi['keterangan']);
        $kataKunciOperasional = [
            'gaji', 'listrik', 'air', 'telpon', 'internet', 
            'sewa', 'transport', 'bensin', 'maintenance',
            'perbaikan', 'admin', 'kantor', 'operasional'
        ];
        
        foreach($kataKunciOperasional as $kata) {
            if(strpos($keterangan, $kata) !== false) {
                return true;
            }
        }
        
        return false;
    }

    // Method untuk generate HTML PDF
    private function generatePdfHtml($data, $tahun, $nama_bulan)
    {
        $nama_perusahaan = "ARS STORE"; // Ganti dengan nama perusahaan
        $alamat_perusahaan = "Jl Bahagia no 20"; // Ganti dengan alamat
        
        $periode = $nama_bulan ? $nama_bulan . ' ' . $tahun : 'Tahun ' . $tahun;
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Laba Rugi</title>
            <style>
                body { 
                    font-family: "Arial", sans-serif; 
                    margin: 0;
                    padding: 20px;
                    color: #333;
                }
                
                .header { 
                    text-align: center; 
                    margin-bottom: 30px; 
                    border-bottom: 3px solid #4a6572;
                    padding-bottom: 15px;
                }
                
                .company-name { 
                    font-size: 22px; 
                    font-weight: bold; 
                    margin-bottom: 5px;
                    color: #2c3e50;
                }
                
                .company-address {
                    font-size: 12px;
                    color: #7f8c8d;
                    margin-bottom: 10px;
                }
                
                .report-title { 
                    font-size: 18px; 
                    margin: 15px 0;
                    color: #2c3e50;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                }
                
                .period { 
                    font-size: 14px; 
                    margin-bottom: 20px;
                    color: #34495e;
                    font-weight: bold;
                }
                
                .table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-bottom: 30px;
                    font-size: 12px;
                }
                
                .table th { 
                    background-color: #f8f9fa; 
                    text-align: left; 
                    padding: 10px 8px; 
                    border: 1px solid #dee2e6;
                    font-weight: bold;
                    color: #495057;
                }
                
                .table td { 
                    padding: 8px; 
                    border: 1px solid #dee2e6;
                }
                
                .text-right { 
                    text-align: right; 
                }
                
                .text-center { 
                    text-align: center; 
                }
                
                .section-title { 
                    background-color: #e9ecef; 
                    font-weight: bold;
                    color: #495057;
                }
                
                .total-row { 
                    font-weight: bold; 
                    background-color: #f8f9fa;
                }
                
                .pendapatan { color: #28a745; }
                .beban { color: #dc3545; }
                .laba { color: #17a2b8; }
                
                .footer { 
                    margin-top: 50px; 
                    font-size: 12px;
                }
                
                .signature { 
                    margin-top: 50px;
                    text-align: right;
                }
                
                .signature-line {
                    border-top: 1px solid #333;
                    width: 200px;
                    display: inline-block;
                    margin-top: 60px;
                }
                
                @page {
                    margin: 50px;
                }
                
                .page-break {
                    page-break-after: always;
                }
                
                .note {
                    font-size: 10px;
                    color: #6c757d;
                    margin-top: 20px;
                    font-style: italic;
                }
                
                /* Tombol untuk browser PDF */
                .pdf-toolbar {
                    position: fixed;
                    top: 10px;
                    right: 10px;
                    background: rgba(255, 255, 255, 0.9);
                    padding: 10px;
                    border-radius: 5px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    z-index: 1000;
                }
                
                .pdf-toolbar button {
                    margin: 0 5px;
                    padding: 5px 10px;
                    border: 1px solid #ddd;
                    background: white;
                    cursor: pointer;
                    border-radius: 3px;
                }
                
                .pdf-toolbar button:hover {
                    background: #f8f9fa;
                }
            </style>
        </head>
        <body>
            
            
            <div class="header">
                <div class="company-name">' . $nama_perusahaan . '</div>
                <div class="company-address">' . $alamat_perusahaan . '</div>
                <div class="report-title">LAPORAN LABA RUGI</div>
                <div class="period">Periode: ' . $periode . '</div>
            </div>
            
            <table class="table">
                <!-- PENDAPATAN -->
                <tr>
                    <th colspan="2" class="section-title">PENDAPATAN</th>
                </tr>
                <tr>
                    <td>Pendapatan Penjualan</td>
                    <td class="text-right pendapatan">Rp ' . number_format($data['pendapatan_penjualan'], 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td>Pendapatan Lainnya</td>
                    <td class="text-right pendapatan">Rp ' . number_format($data['pendapatan_lainnya'], 0, ',', '.') . '</td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL PENDAPATAN</strong></td>
                    <td class="text-right"><strong>Rp ' . number_format($data['total_pendapatan'], 0, ',', '.') . '</strong></td>
                </tr>
                
                <!-- BEBAN -->
                <tr>
                    <td colspan="2" style="height: 10px;"></td>
                </tr>
                <tr>
                    <th colspan="2" class="section-title">BEBAN</th>
                </tr>
                <tr>
                    <td>Beban Pembelian</td>
                    <td class="text-right beban">Rp ' . number_format($data['beban_pembelian'], 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td>Beban Operasional</td>
                    <td class="text-right beban">Rp ' . number_format($data['beban_operasional'], 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td>Beban Lainnya</td>
                    <td class="text-right beban">Rp ' . number_format($data['beban_lainnya'], 0, ',', '.') . '</td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL BEBAN</strong></td>
                    <td class="text-right"><strong>Rp ' . number_format($data['total_beban'], 0, ',', '.') . '</strong></td>
                </tr>
                
                <!-- LABA RUGI -->
                <tr>
                    <td colspan="2" style="height: 10px;"></td>
                </tr>
                <tr class="total-row">
                    <th>LABA/RUGI BERSIH</th>
                    <td class="text-right laba" style="font-size: 14px;">
                        <strong>Rp ' . number_format($data['laba_bersih'], 0, ',', '.') . '</strong>
                    </td>
                </tr>
            </table>
            
            <div class="note">
                * Laporan ini dihasilkan secara otomatis dari sistem.<br>
                * Dicetak pada: ' . date('d/m/Y H:i:s') . '
            </div>
            
            <div class="footer">
                <div class="signature">
                    <br><br><br>
                    <div class="signature-line"></div>
                    <div>Direktur/Manager</div>
                </div>
            </div>
            
            <script>
                // Script untuk PDF viewer
                document.addEventListener("keydown", function(e) {
                    // Ctrl+P untuk print
                    if ((e.ctrlKey || e.metaKey) && e.key === "p") {
                        e.preventDefault();
                        window.print();
                    }
                    // Escape untuk tutup
                    if (e.key === "Escape") {
                        window.close();
                    }
                });
            </script>
        </body>
        </html>';
        
        return $html;
    }

    // Helper method untuk mendapatkan nama bulan
    private function getNamaBulan($bulan)
    {
        $bulanArr = [
            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
            '4' => 'April', '5' => 'Mei', '6' => 'Juni',
            '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        
        return $bulanArr[$bulan] ?? null;
    }

    // Method untuk laporan detail (opsional)
    public function detail()
    {
        $request = service('request');
        $tahun = $request->getGet('tahun') ?: date('Y');
        $bulan = $request->getGet('bulan');
        
        $query = $this->kasModel->select('*');
        $query->where('YEAR(tanggal)', $tahun);
        
        if ($bulan && $bulan != 'all') {
            $query->where('MONTH(tanggal)', $bulan);
        }
        
        $data_kas = $query->orderBy('tanggal', 'ASC')->findAll();
        
        $viewData = [
            'title' => 'Detail Transaksi',
            'tahun' => $tahun,
            'bulan' => $bulan,
            'data_kas' => $data_kas,
            'nama_bulan' => $this->getNamaBulan($bulan)
        ];
        
        return view('laporan/detail', $viewData);
    }
}
?>