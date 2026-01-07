<?php

namespace App\Controllers;

use App\Models\SupplierModel;
use App\Models\BarangModel;
use App\Models\PembelianModel;

class Supplier extends BaseController
{
    protected $supplierModel;
    protected $barangModel;
    protected $pembelianModel;
    
    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
        $this->barangModel = new BarangModel();
        $this->pembelianModel = new PembelianModel();
    }
    
    public function index()
{
    $search = $this->request->getGet('search');

    if ($search) {
        $supplier = $this->supplierModel->getSupplierBySearch($search);
    } else {
        $supplier = $this->supplierModel->getAllSupplier();
    }

    // Ambil data barang dan pembelian untuk setiap supplier
    foreach($supplier as &$item) {
        // Ambil data barang yang memiliki kode_supplier ini
        $item['barang'] = $this->barangModel
            ->where('kode_supplier', $item['kode_supplier'])
            ->findAll();
        
        // Ambil data pembelian dari supplier ini (dengan JOIN barang)
        $item['pembelian'] = $this->pembelianModel
            ->select('pembelian.*, barang.nama_barang, barang.kategori')
            ->join('barang', 'barang.kode_barang = pembelian.kode_barang')
            ->where('pembelian.kode_supplier', $item['kode_supplier'])
            ->orderBy('pembelian.tanggal', 'DESC')
            ->findAll();
        
        // Hitung total pembelian
        $item['total_pembelian'] = 0;
        $item['total_qty'] = 0;
        foreach($item['pembelian'] as $pembelian) {
            $item['total_pembelian'] += $pembelian['total'];
            $item['total_qty'] += $pembelian['qty'];
        }
    }

    $data = [
        'title'  => 'Data Supplier',
        'supplier' => $supplier,
        'search' => $search
    ];
    
    return view('supplier/index', $data);
}
    
    public function create()
    {
        $data = [
            'title' => 'Tambah Supplier',
            'validation' => \Config\Services::validation()
        ];
        
        return view('supplier/create', $data);
    }
    
    public function store()
    {
        // Validasi
        $validation = \Config\Services::validation();
        
        if (!$this->validate([
            'kode_supplier' => 'required|is_unique[supplier.kode_supplier]',
            'nama_supplier' => 'required',
            'telepon' => 'permit_empty|numeric',
            'email' => 'permit_empty|valid_email'
        ])) {
            return redirect()->to('/supplier/create')->withInput()->with('validation', $validation);
        }
        
        $this->supplierModel->save([
            'kode_supplier' => strtoupper($this->request->getVar('kode_supplier')),
            'nama_supplier' => $this->request->getVar('nama_supplier'),
            'alamat' => $this->request->getVar('alamat'),
            'telepon' => $this->request->getVar('telepon'),
            'email' => $this->request->getVar('email')
        ]);
        
        session()->setFlashdata('success', 'Data supplier berhasil ditambahkan');
        return redirect()->to('/supplier');
    }
    
    public function edit($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Supplier tidak ditemukan');
        }
        
        // Ambil data barang dari supplier ini
        $supplier['barang'] = $this->barangModel->where('kode_supplier', $supplier['kode_supplier'])->findAll();
        
        // Ambil data pembelian dari supplier ini (JOIN dengan barang)
        $supplier['pembelian'] = $this->pembelianModel
            ->select('pembelian.*, barang.nama_barang, barang.kategori')
            ->join('barang', 'barang.kode_barang = pembelian.kode_barang', 'left')
            ->where('pembelian.kode_supplier', $supplier['kode_supplier'])
            ->orderBy('pembelian.tanggal', 'DESC')
            ->findAll();
        
        // Hitung statistik
        $supplier['total_pembelian'] = 0;
        $supplier['total_qty'] = 0;
        $supplier['jumlah_transaksi'] = count($supplier['pembelian']);
        foreach($supplier['pembelian'] as $pembelian) {
            $supplier['total_pembelian'] += $pembelian['total'];
            $supplier['total_qty'] += $pembelian['qty'];
        }
    
        $data = [
            'title' => 'Edit Supplier',
            'supplier' => $supplier,
            'validation' => \Config\Services::validation()
        ];
        
        return view('supplier/edit', $data);
    }

public function update($id_supplier)
{
    // Cari supplier berdasarkan id_supplier
    $supplier = $this->supplierModel->where('id_supplier', $id_supplier)->first();
    
    if (!$supplier) {
        session()->setFlashdata('error', 'Supplier tidak ditemukan');
        return redirect()->to('/supplier');
    }
    
    // Validasi
    $validation = \Config\Services::validation();
    
    $rules = [
        'kode_supplier' => 'required',
        'nama_supplier' => 'required',
        'telepon' => 'permit_empty|numeric',
        
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('validation', $validation);
    }
    
    // Siapkan data
    $data = [
        'kode_supplier' => strtoupper($this->request->getVar('kode_supplier')),
        'nama_supplier' => $this->request->getVar('nama_supplier'),
        'alamat' => $this->request->getVar('alamat'),
        'telepon' => $this->request->getVar('telepon'),
        
    ];
    
    // Cek jika kode supplier berubah
    if ($data['kode_supplier'] != $supplier['kode_supplier']) {
        // Cek apakah kode supplier sudah digunakan
        $existing = $this->supplierModel
            ->where('kode_supplier', $data['kode_supplier'])
            ->where('id_supplier !=', $id_supplier)
            ->first();
        
        if ($existing) {
            session()->setFlashdata('error', 'Kode supplier sudah digunakan');
            return redirect()->back()->withInput();
        }
    }
    
    // Update menggunakan Query Builder karena bukan primary key
    $db = \Config\Database::connect();
    $builder = $db->table('supplier');
    
    $result = $builder->where('id_supplier', $id_supplier)
                     ->update($data);
    
    if ($result) {
        session()->setFlashdata('success', 'Data supplier berhasil diupdate');
    } else {
        session()->setFlashdata('error', 'Gagal mengupdate data supplier');
    }
    
    return redirect()->to('/supplier');
}


    public function delete($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            session()->setFlashdata('error', 'Supplier tidak ditemukan');
            return redirect()->to('/supplier');
        }
        
        // Cek apakah supplier digunakan di barang
        $barang = $this->barangModel->where('kode_supplier', $supplier['kode_supplier'])->first();
        
        if ($barang) {
            session()->setFlashdata('error', 'Supplier tidak dapat dihapus karena sudah digunakan dalam data barang');
            return redirect()->to('/supplier');
        }

        // Cek apakah supplier digunakan di pembelian
        $pembelian = $this->pembelianModel->where('kode_supplier', $supplier['kode_supplier'])->first();
        
        if ($pembelian) {
            session()->setFlashdata('error', 'Supplier tidak dapat dihapus karena sudah digunakan dalam data pembelian');
            return redirect()->to('/supplier');
        }
        
        // Hapus supplier
        if ($this->supplierModel->delete($id)) {
            session()->setFlashdata('success', 'Data supplier berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus supplier');
        }
        
        return redirect()->to('/supplier');
    }
    
    public function getSupplierJson()
    {
        $supplier = $this->supplierModel->getAllSupplier();
        return $this->response->setJSON($supplier);
    }
    
  public function detail($id)
{
    $supplier = $this->supplierModel->find($id);
    
    if (!$supplier) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Supplier tidak ditemukan');
    }
    
    // Ambil data pembelian dengan detail barang
    $pembelian = $this->pembelianModel
        ->select('pembelian.*, barang.nama_barang, barang.kategori, barang.harga_beli, barang.harga_jual')
        ->join('barang', 'barang.kode_barang = pembelian.kode_barang')
        ->where('pembelian.kode_supplier', $supplier['kode_supplier'])
        ->orderBy('pembelian.tanggal', 'DESC')
        ->findAll();
    
    // Ambil data barang yang terkait dengan supplier ini
    $barang = $this->barangModel
        ->where('kode_supplier', $supplier['kode_supplier'])
        ->findAll();
    
    // Hitung statistik
    $totalPembelian = 0;
    $totalQty = 0;
    foreach($pembelian as $item) {
        $totalPembelian += $item['total'];
        $totalQty += $item['qty'];
    }
    
    $jumlah_transaksi = count($pembelian);
    
    $data = [
        'title' => 'Detail Supplier - ' . $supplier['nama_supplier'],
        'supplier' => $supplier,
        'pembelian' => $pembelian,
        'barang' => $barang,
        'total_pembelian' => $totalPembelian,
        'total_qty' => $totalQty,
        'jumlah_transaksi' => $jumlah_transaksi
    ];
    
    return view('supplier/detail', $data);
}
    
    // Method untuk mendapatkan data supplier dalam format JSON (untuk AJAX)
    public function getByKode($kode)
    {
        $supplier = $this->supplierModel->where('kode_supplier', $kode)->first();
        
        if (!$supplier) {
            return $this->response->setJSON(['error' => 'Supplier tidak ditemukan']);
        }
        
        return $this->response->setJSON($supplier);
    }

   
}