<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use App\Models\BarangModel;

class Dashboard extends BaseController
{
    protected $penjualanModel;
    protected $barangModel;
    
    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->barangModel = new BarangModel();
    }
    
    public function index()
    {
          // TOTAL STOK BARANG
    $totalStok = $this->barangModel
        ->selectSum('stok')
        ->first()['stok'] ?? 0;
        // Hitung total barang terjual (sum dari qty)
        $total_barang_terjual = $this->penjualanModel->getTotalBarangTerjual();
        
        // Hitung total omset (sum dari total penjualan)
        $total_omset = $this->penjualanModel->getTotalOmset();
        
        // Hitung total keuntungan
        $total_keuntungan = $this->calculateTotalKeuntungan();
        
        // Ambil data untuk chart (contoh: penjualan 7 hari terakhir)
        $chartData = $this->getChartData();
        
        // Ambil data untuk pie chart (produk terlaris)
        $pieChartData = $this->getPieChartData();
        
        $data = [
            'title' => 'Dashboard Admin',
            'totalStok' => $totalStok,
            'total_barang_terjual' => $total_barang_terjual,
            'total_omset' => $this->formatRupiah($total_omset),
            'total_keuntungan' => $this->formatRupiah($total_keuntungan),
            'chart_labels' => json_encode($chartData['labels']),
            'chart_data' => json_encode($chartData['data']),
            'pie_labels' => json_encode($pieChartData['labels']),
            'pie_data' => json_encode($pieChartData['data']),
            'pie_colors' => json_encode($pieChartData['colors'])
        ];
        
        return view('dashboard', $data);
    }
    
    /**
     * Menghitung total keuntungan
     * Logika: Keuntungan = (Harga Jual - Harga Beli) * Qty
     * Asumsi: Data harga beli ada di tabel barang
     */
    private function calculateTotalKeuntungan()
    {
        $db = \Config\Database::connect();
        
        // Query untuk menghitung total keuntungan
        $query = $db->table('penjualan')
                   ->select('SUM((penjualan.harga_jual - barang.harga_beli) * penjualan.qty) as total_keuntungan')
                   ->join('barang', 'barang.kode_barang = penjualan.kode_barang')
                   ->get();
        
        $result = $query->getRow();
        
        return $result ? $result->total_keuntungan : 0;
    }
    
    /**
     * Mendapatkan data untuk area chart (7 hari terakhir)
     */
    private function getChartData()
    {
        $db = \Config\Database::connect();
        
        // Ambil data 7 hari terakhir
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-6 days', strtotime($endDate)));
        
        // Generate semua tanggal dalam rentang
        $dates = [];
        $current = strtotime($startDate);
        $last = strtotime($endDate);
        
        while ($current <= $last) {
            $dates[date('Y-m-d', $current)] = 0;
            $current = strtotime('+1 day', $current);
        }
        
        // Query data penjualan per hari
        $query = $db->table('penjualan')
                   ->select("DATE(tanggal) as tanggal, SUM(total) as total_harian")
                   ->where('tanggal >=', $startDate)
                   ->where('tanggal <=', $endDate)
                   ->groupBy('DATE(tanggal)')
                   ->orderBy('tanggal', 'ASC')
                   ->get();
        
        $results = $query->getResultArray();
        
        // Format data untuk chart
        $labels = [];
        $data = [];
        
        foreach ($dates as $date => $value) {
            // Format label (misal: 01 Jan)
            $labels[] = date('d M', strtotime($date));
            
            // Cari data untuk tanggal ini
            $found = false;
            foreach ($results as $row) {
                if ($row['tanggal'] == $date) {
                    $data[] = (float)$row['total_harian'];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $data[] = 0;
            }
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
    
    /**
     * Mendapatkan data untuk pie chart (5 produk terlaris)
     */
    private function getPieChartData()
    {
        $db = \Config\Database::connect();
        
        // Query 5 produk terlaris berdasarkan qty
        $query = $db->table('penjualan')
                   ->select('barang.nama_barang, SUM(penjualan.qty) as total_terjual')
                   ->join('barang', 'barang.kode_barang = penjualan.kode_barang')
                   ->groupBy('penjualan.kode_barang')
                   ->orderBy('total_terjual', 'DESC')
                   ->limit(5)
                   ->get();
        
        $results = $query->getResultArray();
        
        // Jika tidak ada data, beri data dummy
        if (empty($results)) {
            return [
                'labels' => ['Tidak ada data'],
                'data' => [100],
                'colors' => ['#4e73df']
            ];
        }
        
        $labels = [];
        $data = [];
        $colors = [
            '#4e73df', // biru
            '#1cc88a', // hijau
            '#36b9cc', // cyan
            '#f6c23e', // kuning
            '#e74a3b'  // merah
        ];
        
        foreach ($results as $index => $row) {
            $labels[] = $row['nama_barang'];
            $data[] = (int)$row['total_terjual'];
        }
        
        // Sesuaikan jumlah warna dengan jumlah data
        $usedColors = array_slice($colors, 0, count($data));
        
        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => $usedColors
        ];
    }
    
    /**
     * Format angka ke Rupiah
     */
    private function formatRupiah($angka)
    {
        if (is_numeric($angka)) {
            return 'Rp ' . number_format($angka, 0, ',', '.');
        }
        return 'Rp 0';
    }
    
    /**
     * Untuk AJAX request data chart (optional)
     */
    public function getChartDataAjax()
    {
        $chartData = $this->getChartData();
        $pieChartData = $this->getPieChartData();
        
        return $this->response->setJSON([
            'success' => true,
            'area_chart' => $chartData,
            'pie_chart' => $pieChartData
        ]);
    }
}