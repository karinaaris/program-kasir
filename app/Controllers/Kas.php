<?php

namespace App\Controllers;

use App\Models\KasModel;
use App\Models\PenjualanModel;

class Kas extends BaseController
{
    protected $kasModel;
    protected $penjualanModel;
    
    public function __construct()
    {
        $this->kasModel = new KasModel();
        $this->penjualanModel = new PenjualanModel();
    }
    
    public function index()
    {
        $search = $this->request->getGet('search');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $jenis = $this->request->getGet('jenis');
        $sumber = $this->request->getGet('sumber');
        
        if ($sumber == 'penjualan') {
            $this->kasModel->like('keterangan', 'Penjualan', 'after');
        } elseif ($sumber == 'pembelian') {
            $this->kasModel->like('keterangan', 'Pembelian', 'after');
        } elseif ($sumber == 'lainnya') {
            $this->kasModel->notLike('keterangan', 'Penjualan', 'after')
                          ->notLike('keterangan', 'Pembelian', 'after');
        }
        
        $kas = $this->kasModel->getKasData($search, $startDate, $endDate, $jenis);
        
        $totalMasuk = $this->kasModel->getTotalMasuk($startDate, $endDate);
        $totalKeluar = $this->kasModel->getTotalKeluar($startDate, $endDate);
        $totalPenjualan = $this->kasModel->getTotalPenjualan($startDate, $endDate);
        $totalPembelian = $this->kasModel->getTotalPembelian($startDate, $endDate);
        $saldoKas = $totalMasuk - $totalKeluar;
        
        $data = [
            'title' => 'Data Kas',
            'kas' => $kas,
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'jenis' => $jenis,
            'sumber' => $sumber,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'total_penjualan' => $totalPenjualan,
            'total_pembelian' => $totalPembelian,
            'saldo_kas' => $saldoKas
        ];
        
        return view('kas/index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Tambah Transaksi Kas',
            'validation' => \Config\Services::validation()
        ];
        
        return view('kas/create', $data);
    }
    
    public function store()
    {
        $validation = \Config\Services::validation();
        
        if (!$this->validate([
            'tanggal' => 'required|valid_date',
            'keterangan' => 'required',
            'jenis' => 'required|in_list[Masuk,Keluar]',
            'jumlah' => 'required|numeric|greater_than[1]'
        ])) {
            return redirect()->to('/kas/create')->withInput()->with('validation', $validation);
        }
        
        $this->kasModel->save([
            'tanggal' => $this->request->getVar('tanggal'),
            'keterangan' => $this->request->getVar('keterangan'),
            'jenis' => $this->request->getVar('jenis'),
            'jumlah' => $this->request->getVar('jumlah')
        ]);
        
        session()->setFlashdata('success', 'Transaksi kas berhasil ditambahkan');
        return redirect()->to('/kas');
    }
    
    public function edit($id_kas)
    {
        $kas = $this->kasModel->find($id_kas);
        
        if (!$kas) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data kas tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Transaksi Kas',
            'kas' => $kas,
            'validation' => \Config\Services::validation()
        ];
        
        return view('kas/edit', $data);
    }
    
    public function update($id_kas)
    {
        $kas = $this->kasModel->find($id_kas);
        
        if (!$kas) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data kas tidak ditemukan');
        }
        
        $validation = \Config\Services::validation();
        
        if (!$this->validate([
            'tanggal' => 'required|valid_date',
            'keterangan' => 'required',
            'jenis' => 'required|in_list[Masuk,Keluar]',
            'jumlah' => 'required|numeric|greater_than[1]'
        ])) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }
        
        $data = [
            'tanggal' => $this->request->getVar('tanggal'),
            'keterangan' => $this->request->getVar('keterangan'),
            'jenis' => $this->request->getVar('jenis'),
            'jumlah' => $this->request->getVar('jumlah')
        ];
        
        $this->kasModel->update($id_kas, $data);
        
        session()->setFlashdata('success', 'Data transaksi kas berhasil diupdate');
        return redirect()->to('/kas');
    }
    
    public function delete($id_kas)
    {
        $kas = $this->kasModel->find($id_kas);
        
        if (!$kas) {
            session()->setFlashdata('error', 'Data kas tidak ditemukan');
            return redirect()->to('/kas');
        }
        
        $this->kasModel->delete($id_kas);
        
        session()->setFlashdata('success', 'Data transaksi kas berhasil dihapus');
        return redirect()->to('/kas');
    }
    
    public function printPdf()
    {
        $search = $this->request->getGet('search');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $jenis = $this->request->getGet('jenis');
        
        $kas = $this->kasModel->getKasData($search, $startDate, $endDate, $jenis);
        
        $totalMasuk = $this->kasModel->getTotalMasuk($startDate, $endDate);
        $totalKeluar = $this->kasModel->getTotalKeluar($startDate, $endDate);
        $saldoKas = $totalMasuk - $totalKeluar;
        
        $data = [
            'title' => 'Laporan Kas',
            'kas' => $kas,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_kas' => $saldoKas,
            'tanggal' => date('d/m/Y'),
            'start_date' => $startDate ? date('d/m/Y', strtotime($startDate)) : '',
            'end_date' => $endDate ? date('d/m/Y', strtotime($endDate)) : '',
            'jenis' => $jenis
        ];
        
        return view('kas/print', $data);
    }
    
    public function laporan()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        
        $statistik = $this->kasModel->getStatistikPerBulan($tahun);
        
        $totalMasukTahunan = 0;
        $totalKeluarTahunan = 0;
        
        foreach ($statistik as $item) {
            $totalMasukTahunan += $item['total_masuk'];
            $totalKeluarTahunan += $item['total_keluar'];
        }
        
        $data = [
            'title' => 'Laporan Kas Tahunan',
            'statistik' => $statistik,
            'tahun' => $tahun,
            'total_masuk_tahunan' => $totalMasukTahunan,
            'total_keluar_tahunan' => $totalKeluarTahunan,
            'saldo_tahunan' => $totalMasukTahunan - $totalKeluarTahunan
        ];
        
        return view('kas/laporan', $data);
    }
    
    public function syncPenjualan()
    {
        $allPenjualan = $this->penjualanModel->getPenjualanWithBarang();
        
        $count = 0;
        foreach ($allPenjualan as $penjualan) {
            if (!isset($penjualan['no_penjualan']) || empty($penjualan['no_penjualan'])) {
                $no_penjualan = 'PJN-' . date('Ymd', strtotime($penjualan['tanggal'])) . '-' . str_pad($penjualan['id_jual'], 4, '0', STR_PAD_LEFT);
                $this->penjualanModel->update($penjualan['id_jual'], ['no_penjualan' => $no_penjualan]);
            } else {
                $no_penjualan = $penjualan['no_penjualan'];
            }
            
            $cekKas = $this->kasModel->where('keterangan', 'LIKE', '%' . $no_penjualan . '%')->first();
            
            if (!$cekKas) {
                $dataKas = [
                    'tanggal' => $penjualan['tanggal'],
                    'keterangan' => 'Penjualan ' . $penjualan['nama_barang'] . ' (' . $penjualan['qty'] . ' pcs)',
                    'jenis' => 'Masuk',
                    'jumlah' => $penjualan['total'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $this->kasModel->insert($dataKas);
                $count++;
            }
        }
        
        session()->setFlashdata('success', 'Berhasil sinkronisasi ' . $count . ' data penjualan ke kas');
        return redirect()->to('/kas');
    }


 
}