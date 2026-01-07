<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use App\Models\BarangModel;

class Penjualan extends BaseController
{
    protected $penjualanModel;
    protected $barangModel;
    
    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->barangModel = new BarangModel();
    }
    
    /**
     * Menampilkan halaman utama penjualan
     */
    public function index()
    {
        $search = $this->request->getGet('search');
        
        $data = [
            'title' => 'Data Penjualan',
            'penjualan' => $this->penjualanModel->getPenjualanWithBarang($search),
            'search' => $search
        ];
        
        return view('penjualan/index', $data);
    }
    
    /**
     * Menampilkan form tambah penjualan
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Penjualan',
            'barang' => $this->barangModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('penjualan/create', $data);
    }
    
    /**
     * Menyimpan data penjualan baru - VERSI FIXED
     */
    public function store()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        
        if (!$this->validate($this->penjualanModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }
        
        // Ambil data dari form
        $tanggal = $this->request->getPost('tanggal');
        $kode_barang = $this->request->getPost('kode_barang');
        $qty = (int)$this->request->getPost('qty');
        $harga_jual = (float)$this->request->getPost('harga_jual');
        $total = $qty * $harga_jual;
        
        // Cek stok barang
        $barang = $this->barangModel->where('kode_barang', $kode_barang)->first();
        
        if (!$barang) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan!')->withInput();
        }
        
        if ($barang['stok'] < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $barang['stok'])->withInput();
        }
        
        // Mulai transaksi database
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Data untuk disimpan - SESUAI STRUKTUR DATABASE
            $penjualanData = [
                'tanggal' => $tanggal,
                'kode_barang' => $kode_barang,
                'qty' => $qty,
                'harga_jual' => $harga_jual,
                'total' => $total,
                // HAPUS 'no_penjualan' karena tidak ada di database
                // HAPUS 'created_at' karena sudah auto timestamp di DB
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Simpan data penjualan
            $penjualanId = $this->penjualanModel->insert($penjualanData);
            
            if (!$penjualanId) {
                throw new \Exception('Gagal menyimpan penjualan');
            }
            
            // Kurangi stok barang
            $newStok = $barang['stok'] - $qty;
            $this->barangModel->update($barang['id_barang'], ['stok' => $newStok]);
            
            // Coba buat entri kas otomatis (jika model tersedia)
            try {
                if (class_exists('\App\Models\KasModel')) {
                    $this->penjualanModel->createKasEntryFromPenjualan($penjualanData);
                }
            } catch (\Exception $e) {
                // Log error kas tapi jangan gagalkan transaksi
                log_message('error', 'Gagal membuat entri kas: ' . $e->getMessage());
            }
            
            $db->transCommit();
            
            return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil ditambahkan!');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Gagal menyimpan penjualan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan penjualan. Silakan coba lagi.')->withInput();
        }
    }
    
    /**
     * Menampilkan form edit penjualan
     */
    public function edit($id_jual)
    {
        $penjualan = $this->penjualanModel->getPenjualanById($id_jual);
        
        if (!$penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Edit Penjualan',
            'penjualan' => $penjualan,
            'barang' => $this->barangModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('penjualan/edit', $data);
    }
    
    /**
     * Mengupdate data penjualan - VERSI FIXED
     */
    public function update($id_jual)
    {
        // Cek apakah data penjualan ada
        $oldPenjualan = $this->penjualanModel->find($id_jual);
        
        if (!$oldPenjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan!');
        }
        
        // Validasi input
        $validation = \Config\Services::validation();
        
        if (!$this->validate($this->penjualanModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }
        
        // Ambil data dari form
        $tanggal = $this->request->getPost('tanggal');
        $kode_barang = $this->request->getPost('kode_barang');
        $qty = (int)$this->request->getPost('qty');
        $harga_jual = (float)$this->request->getPost('harga_jual');
        $total = $qty * $harga_jual;
        
        // Cek barang baru
        $barang = $this->barangModel->where('kode_barang', $kode_barang)->first();
        
        if (!$barang) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan!')->withInput();
        }
        
        // Mulai transaksi database
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Kembalikan stok lama jika barang berubah atau qty berubah
            if ($oldPenjualan['kode_barang'] != $kode_barang || $oldPenjualan['qty'] != $qty) {
                // Kembalikan stok untuk barang lama
                $oldBarang = $this->barangModel->where('kode_barang', $oldPenjualan['kode_barang'])->first();
                if ($oldBarang) {
                    $oldStok = $oldBarang['stok'] + $oldPenjualan['qty'];
                    $this->barangModel->update($oldBarang['id_barang'], ['stok' => $oldStok]);
                }
                
                // Kurangi stok untuk barang baru
                $availableStok = $barang['stok'];
                if ($oldPenjualan['kode_barang'] == $kode_barang) {
                    // Jika barang sama, hitung stok yang benar
                    $availableStok = $barang['stok'] + $oldPenjualan['qty'];
                }
                
                if ($availableStok < $qty) {
                    throw new \Exception('Stok tidak mencukupi! Stok tersedia: ' . $availableStok);
                }
                
                $newStok = $availableStok - $qty;
                $this->barangModel->update($barang['id_barang'], ['stok' => $newStok]);
            }
            
            // Update data penjualan - SESUAI STRUKTUR DATABASE
            $penjualanData = [
                'tanggal' => $tanggal,
                'kode_barang' => $kode_barang,
                'qty' => $qty,
                'harga_jual' => $harga_jual,
                'total' => $total,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->penjualanModel->update($id_jual, $penjualanData);
            
            $db->transCommit();
            
            return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil diupdate!');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Gagal update penjualan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal update penjualan: ' . $e->getMessage())->withInput();
        }
    }
    
    /**
     * Menghapus data penjualan
     */
    public function delete($id_jual)
    {
        if ($this->request->getMethod() == 'post') {
            $result = $this->penjualanModel->deletePenjualan($id_jual);
            
            if ($result) {
                return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil dihapus!');
            } else {
                return redirect()->to('/penjualan')->with('error', 'Gagal menghapus data penjualan!');
            }
        }
        
        return redirect()->to('/penjualan');
    }
    
    /**
     * Menampilkan halaman laporan
     */
    public function laporan()
    {
        $data = [
            'title' => 'Laporan Penjualan',
            'barang' => $this->barangModel->findAll()
        ];
        
        return view('penjualan/laporan', $data);
    }
    
    /**
     * Mencetak laporan PDF
     */
    public function printPdf()
    {
        $jenis = $this->request->getGet('jenis') ?? 'keseluruhan';
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $kode_barang = $this->request->getGet('kode_barang');
        
        // Data untuk view
        $data = [
            'title' => 'Laporan Penjualan',
            'judulLaporan' => 'Laporan Penjualan',
            'tanggal' => date('d/m/Y H:i:s'),
            'jenis' => $jenis,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];
        
        // Ambil data berdasarkan jenis laporan
        switch ($jenis) {
            case 'perbulan':
                $data['penjualan'] = $this->penjualanModel->getPenjualanPerBulan($bulan, $tahun);
                $data['totalQty'] = $this->penjualanModel->getTotalQtyPerBulan($bulan, $tahun);
                $data['totalPenjualan'] = $this->penjualanModel->getTotalPenjualanPerBulan($bulan, $tahun);
                $data['judulLaporan'] = 'Laporan Penjualan Bulan ' . date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun));
                break;
                
            case 'perbarang':
                if ($kode_barang) {
                    $data['penjualan'] = $this->penjualanModel->getPenjualanPerBarang($kode_barang);
                    $data['totalQty'] = $this->penjualanModel->getTotalQtyPerBarang($kode_barang);
                    $data['totalPenjualan'] = $this->penjualanModel->getTotalPenjualanPerBarang($kode_barang);
                    
                    // Info barang
                    $barang = $this->barangModel->where('kode_barang', $kode_barang)->first();
                    if ($barang) {
                        $data['barangInfo'] = [
                            'kode_barang' => $barang['kode_barang'],
                            'nama_barang' => $barang['nama_barang'],
                            'kategori' => $barang['kategori']
                        ];
                        $data['judulLaporan'] = 'Laporan Penjualan - ' . $barang['nama_barang'];
                    }
                } else {
                    $data['penjualan'] = [];
                    $data['totalQty'] = 0;
                    $data['totalPenjualan'] = 0;
                }
                break;
                
            default: // keseluruhan
                $data['penjualan'] = $this->penjualanModel->getPenjualanWithBarang();
                $data['totalQty'] = $this->penjualanModel->getTotalQty();
                $data['totalPenjualan'] = $this->penjualanModel->getTotalPenjualan();
                $data['judulLaporan'] = 'Laporan Penjualan Keseluruhan';
                break;
        }
        
        // Jika tidak ada data penjualan
        if (empty($data['penjualan'])) {
            $data['penjualan'] = [];
            $data['totalQty'] = 0;
            $data['totalPenjualan'] = 0;
        }
        
        return view('penjualan/print', $data);
    }
}