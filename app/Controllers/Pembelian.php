<?php

namespace App\Controllers;


use App\Models\PembelianModel;
use App\Models\BarangModel;
use App\Models\PenjualanModel;
use App\Models\KasModel;
use App\Models\SupplierModel;

class Pembelian extends BaseController
{

    protected $pembelianModel;
    protected $barangModel;
    protected $kasModel;
    protected $supplierModel;
 
   public function __construct()
{
    $this->pembelianModel = new PembelianModel();
    $this->barangModel = new BarangModel();
    $this->kasModel = new KasModel();
    $this->supplierModel = new SupplierModel(); // Tambahkan ini
}

    public function index()
    {
        $search = $this->request->getGet('search');
        
        if ($search) {
            $pembelian = $this->pembelianModel->like('kode_barang', $search)
                                            ->orLike('tanggal', $search)
                                            ->orderBy('tanggal', 'DESC')
                                            ->findAll();
        } else {
            $pembelian = $this->pembelianModel->getPembelianWithBarang();
        }

        $data = [
            'title' => 'Data Pembelian',
            'pembelian' => $pembelian,
            'search' => $search
        ];

        return view('pembelian/index', $data);
    }

 
    

 // Ubah method create()
public function create()
{
    $supplier = new SupplierModel(); // Tambahkan
    
    $data = [
        'title' => 'Tambah Pembelian',
        'barang' => $this->barangModel->findAll(),
        'supplier' => $supplier->getAllSupplier(), // Tambahkan ini
        'validation' => \Config\Services::validation()
    ];

    return view('pembelian/create', $data);
}

public function store()
{
    $validation = \Config\Services::validation();
    
    if (!$this->validate([
        'tanggal' => 'required',
        'kode_supplier' => 'required',
        'kode_barang' => 'required',
        'qty' => 'required|numeric|greater_than[0]',
        'harga_beli' => 'required|numeric|greater_than[0]'
    ])) {
        return redirect()->to('/pembelian/create')->withInput()->with('validation', $validation);
    }

    $kode_supplier = $this->request->getVar('kode_supplier');
    $kode_barang = $this->request->getVar('kode_barang');
    $qty = $this->request->getVar('qty');
    $harga_beli = $this->request->getVar('harga_beli');
    $total = $qty * $harga_beli;
    $tanggal = $this->request->getVar('tanggal');

    // 1. Simpan pembelian
    $this->pembelianModel->save([
        'tanggal' => $tanggal,
        'kode_supplier' => $kode_supplier,
        'kode_barang' => $kode_barang,
        'qty' => $qty,
        'harga_beli' => $harga_beli,
        'total' => $total
    ]);

    // 2. Update kode_supplier di tabel barang
    $this->barangModel->where('kode_barang', $kode_barang)
                      ->set(['kode_supplier' => $kode_supplier])
                      ->update();

    // 3. Update stok barang
    $this->barangModel->updateStokBarang($kode_barang, $qty, 'pembelian');

    // 4. Catat kas keluar
    if (class_exists('App\Models\KasModel')) {
        $this->kasModel->save([
            'tanggal' => $tanggal,
            'keterangan' => 'Pembelian barang ' . $kode_barang . ' dari supplier ' . $kode_supplier,
            'jenis' => 'Keluar',
            'jumlah' => $total
        ]);
    }

    session()->setFlashdata('success', 'Data pembelian berhasil ditambahkan');
    return redirect()->to('/pembelian');
}

 
    // Ubah method edit()
public function edit($id)
{
    $pembelian = $this->pembelianModel->getPembelianById($id);
    
    if (!$pembelian) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pembelian tidak ditemukan');
    }
    
    $supplier = new SupplierModel(); // Tambahkan
    
    $data = [
        'title' => 'Edit Pembelian',
        'pembelian' => $pembelian,
        'barang' => $this->barangModel->findAll(),
        'supplier' => $supplier->getAllSupplier(), // Tambahkan ini
        'validation' => \Config\Services::validation()
    ];

    return view('pembelian/edit', $data);
}

   public function update($id)
{
    $pembelian = $this->pembelianModel->find($id);
    
    if (!$pembelian) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pembelian tidak ditemukan');
    }
    
    $validation = \Config\Services::validation();
    
    if (!$this->validate([
        'tanggal' => 'required',
        'kode_supplier' => 'required',
        'kode_barang' => 'required',
        'qty' => 'required|numeric|greater_than[0]',
        'harga_beli' => 'required|numeric|greater_than[0]'
    ])) {
        return redirect()->back()->withInput()->with('validation', $validation);
    }

    $kode_supplier = $this->request->getVar('kode_supplier');
    $kode_barang = $this->request->getVar('kode_barang');
    $qty = $this->request->getVar('qty');
    $harga_beli = $this->request->getVar('harga_beli');
    $total = $qty * $harga_beli;
    $tanggal = $this->request->getVar('tanggal');

    // Periksa apakah ada perubahan kode barang, supplier, atau quantity
    if ($pembelian['kode_barang'] != $kode_barang || 
        $pembelian['kode_supplier'] != $kode_supplier || 
        $pembelian['qty'] != $qty) {
        
        // Kembalikan stok lama
        $this->barangModel->kurangiStokBarang($pembelian['kode_barang'], $pembelian['qty']);
        
        // Update kode_supplier di barang baru
        $this->barangModel->where('kode_barang', $kode_barang)
                          ->set(['kode_supplier' => $kode_supplier])
                          ->update();
        
        // Tambah stok baru
        $this->barangModel->updateStokBarang($kode_barang, $qty);
        
        // Reset kode_supplier di barang lama (jika barang berubah)
        if ($pembelian['kode_barang'] != $kode_barang) {
            $this->barangModel->where('kode_barang', $pembelian['kode_barang'])
                              ->set(['kode_supplier' => null])
                              ->update();
        }
    }

    // Update pembelian
    $data = [
        'tanggal' => $tanggal,
        'kode_supplier' => $kode_supplier,
        'kode_barang' => $kode_barang,
        'qty' => $qty,
        'harga_beli' => $harga_beli,
        'total' => $total
    ];
    
    $this->pembelianModel->update($id, $data);

    // Update kas
    if (class_exists('App\Models\KasModel')) {
        $kas_lama = $this->kasModel
                        ->where('keterangan', 'Pembelian barang ' . $pembelian['kode_barang'])
                        ->where('jumlah', $pembelian['total'])
                        ->where('jenis', 'Keluar')
                        ->first();
        
        if ($kas_lama) {
            $this->kasModel->update($kas_lama['id'], [
                'tanggal'    => $tanggal,
                'keterangan' => 'Pembelian barang ' . $kode_barang . ' dari supplier ' . $kode_supplier,
                'jumlah'     => $total
            ]);
        }
    }

    session()->setFlashdata('success', 'Data pembelian berhasil diupdate');
    return redirect()->to('/pembelian');
}

    public function delete($id)
    {
        $pembelian = $this->pembelianModel->find($id);
        
        if ($pembelian) {
            // Kembalikan stok
            $this->barangModel->kurangiStokBarang($pembelian['kode_barang'], $pembelian['qty']);
            
            // Hapus kas keluar (jika ada)
            if (class_exists('App\Models\KasModel')) {
                $this->kasModel->where('keterangan', 'Pembelian barang ' . $pembelian['kode_barang'])
                              ->where('jumlah', $pembelian['total'])
                              ->where('jenis', 'Keluar')
                              ->delete();
            }
            
            // Hapus pembelian
            $this->pembelianModel->delete($id);
            
            session()->setFlashdata('success', 'Data pembelian berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Data pembelian tidak ditemukan');
        }
        
        return redirect()->to('/pembelian');
    }

    /**
     * Menampilkan form filter laporan
     */
    public function laporan()
    {
        $supplier = new SupplierModel();
        
        $data = [
            'title' => 'Laporan Pembelian',
            'supplier' => $supplier->getAllSupplier(),
            'validation' => \Config\Services::validation()
        ];

        return view('pembelian/laporan', $data);
    }

    /**
     * Menampilkan hasil laporan
     */
    public function generateLaporan()
    {
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');
        $supplier = $this->request->getVar('kode_supplier');

        $pembelian = $this->pembelianModel->getLaporanPembelian($startDate, $endDate, $supplier);
        $total = $this->pembelianModel->getTotalPembelian($startDate, $endDate, $supplier);

        $data = [
            'title' => 'Laporan Pembelian',
            'pembelian' => $pembelian,
            'total' => $total,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'kode_supplier' => $supplier,
            'supplier' => $this->supplierModel->find($supplier)
        ];

        return view('pembelian/hasil_laporan', $data);
    }

   public function cetakLaporan()
    {
        // Ambil parameter dari GET
        $start_date    = $this->request->getGet('start_date');
        $end_date      = $this->request->getGet('end_date');
        $kode_supplier = $this->request->getGet('kode_supplier');

        // Ambil data pembelian
        $pembelian = $this->pembelianModel->getLaporanPembelian(
            $start_date,
            $end_date,
            $kode_supplier
        );

        // Ambil data supplier (jika dipilih)
        $supplier = null;
        if (!empty($kode_supplier)) {
            $supplier = $this->supplierModel
                ->where('kode_supplier', $kode_supplier)
                ->first();
        }

        // ==========================
        // HITUNG TOTAL
        // ==========================
        $total_qty        = 0;
        $total_pembelian  = 0;

        foreach ($pembelian as $row) {
            $total_qty       += (int) $row['qty'];
            $total_pembelian += (int) $row['total'];
        }

        $total = [
            'total_qty'        => $total_qty,
            'total_pembelian' => $total_pembelian,
        ];

        // ==========================
        // KIRIM KE VIEW
        // ==========================
        return view('pembelian/cetak_laporan', [
            'title'         => 'Laporan Pembelian',
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'kode_supplier' => $kode_supplier,
            'supplier'      => $supplier,
            'pembelian'     => $pembelian,
            'total'         => $total, // 🔥 INI KUNCI
        ]);
    }

}