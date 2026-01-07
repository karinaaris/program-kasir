<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\SupplierModel;

use Dompdf\Dompdf;
use Dompdf\Options;

class Barang extends BaseController
{
    protected $barangModel;
    protected $transaksiModel;
    protected $supplierModel;
    // Di Barang.php controller, ubah konstruktor dan beberapa method:

public function __construct()
{
    $this->barangModel = new BarangModel();
    $this->transaksiModel = new TransaksiModel();
    $this->supplierModel = new SupplierModel(); // Tambahkan ini
}

public function index()
{
    $search = $this->request->getGet('search');

    if ($search) {
        $barang = $this->barangModel->getBarangBySearch($search);
    } else {
        $barang = $this->barangModel->getBarangWithSupplier(); // Ubah ini
    }

    $data = [
        'title'  => 'Data Barang',
        'barang' => $barang,
        'search' => $search
    ];
    
    return view('barang/index', $data);
}

public function create()
{
    $supplier = new SupplierModel(); // Tambahkan ini
    
    $data = [
        'title' => 'Tambah Barang',
        'validation' => \Config\Services::validation(),
        'supplier' => $supplier->getAllSupplier() // Tambahkan ini
    ];
    
    return view('barang/create', $data);
}

public function edit($id)
{
    $barang = $this->barangModel->getBarangByIdWithSupplier($id); // Ubah ini
    
    if (!$barang) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
    }
    
    $supplier = new SupplierModel(); // Tambahkan ini
    
    $data = [
        'title' => 'Edit Barang',
        'barang' => $barang,
        'validation' => \Config\Services::validation(),
        'supplier' => $supplier->getAllSupplier() // Tambahkan ini
    ];
    
    return view('barang/edit', $data);
}

public function store()
{
    // Tambahkan kode_supplier ke validasi
    if (!$this->validate([
        'kode_barang' => 'required|is_unique[barang.kode_barang]',
        'nama_barang' => 'required',
        'harga_beli' => 'required|numeric',
        'harga_jual' => 'required|numeric',
        'stok' => 'required|integer',
        'kategori' => 'required'
    ])) {
        return redirect()->to('/barang/create')->withInput()->with('validation', $validation);
    }
    
    $this->barangModel->save([
        'kode_barang' => $this->request->getVar('kode_barang'),
        'nama_barang' => $this->request->getVar('nama_barang'),
        'kategori' => $this->request->getVar('kategori'),
        'harga_beli' => $this->request->getVar('harga_beli'),
        'harga_jual' => $this->request->getVar('harga_jual'),
        'stok' => $this->request->getVar('stok'),
        'kode_supplier' => $this->request->getVar('kode_supplier') // Tambahkan ini
    ]);
    
    session()->setFlashdata('success', 'Data barang berhasil ditambahkan!');
    return redirect()->to('/barang');
}


    public function update($id)
    {
        $barang = $this->barangModel->find($id);
        
        if (!$barang) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
        }
        
        $kode_barang = $this->request->getPost('kode_barang');
        $nama_barang = $this->request->getPost('nama_barang');
        $kategori = $this->request->getPost('kategori');
        $harga_beli = $this->request->getPost('harga_beli');
        $harga_jual = $this->request->getPost('harga_jual');
        $stok = $this->request->getPost('stok');

        // Aturan validasi untuk update (kode_barang bisa tetap sama)
        $rules = [
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer'
        ];
        
        // Jika kode_barang berubah, validasi unique
        if ($this->request->getVar('kode_barang') != $barang['kode_barang']) {
            $rules['kode_barang'] = 'required|is_unique[barang.kode_barang]';
        } else {
            $rules['kode_barang'] = 'required';
        }
        
        $validation = \Config\Services::validation();
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }
        
        $data = [
            'kode_barang' => $kode_barang,
            'nama_barang' => $nama_barang,
            'kategori' => $kategori,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'stok' => (int)$stok 
        ];
        
        $db = db_connect();  // Helper function CI4
        $builder = $db->table('barang');
        
        $result = $builder->where('id_barang', $id)->update($data);
        
        if ($result) {
            session()->setFlashdata('success', 'Data barang berhasil diupdate');
        } else {
            session()->setFlashdata('error', 'Gagal mengupdate data barang');
        }
        
        return redirect()->to('/barang');
    }
    
     // PERBAIKAN: Ubah parameter dari $kode_barang menjadi $id
    public function delete($id)
    {
        $barang = $this->barangModel->find($id);
        
        if (!$barang) {
            session()->setFlashdata('error', 'Barang tidak ditemukan');
            return redirect()->to('/barang');
        }
        
        // Cek apakah barang digunakan di transaksi sebelum menghapus
        $transaksi = $this->transaksiModel->where('kode_barang', $id)->first();
        
        if ($transaksi) {
            session()->setFlashdata('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi');
            return redirect()->to('/barang');
        }
        
        // Hapus barang
        if ($this->barangModel->delete($id)) {
            session()->setFlashdata('success', 'Data barang berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus barang');
        }
        
        return redirect()->to('/barang');
    }
    
    public function search()
    {
        $search = $this->request->getVar('search');

        if (empty($search)) {
            $data = $this->barangModel->findAll();
            return $this->response->setJSON($data);
        }

        $data = $this->barangModel
            ->like('nama_barang', $search)
            ->orLike('kode_barang', $search)
            ->orLike('kategori', $search)
            ->findAll();
        
        return $this->response->setJSON($data);
    }

    public function laporan()
    {
        $jenis = $this->request->getGet('jenis') ?? 'keseluruhan';
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        
        // Jika bulanan tapi bulan belum dipilih, set bulan sekarang
        if ($jenis == 'bulanan' && empty($bulan)) {
            $bulan = date('Y-m');
        }
        
        // Filter data
        if ($jenis == 'bulanan' && !empty($bulan)) {
            $barang = $this->barangModel
                ->where("DATE_FORMAT(created_at, '%Y-%m')", $bulan)
                ->orWhere("DATE_FORMAT(updated_at, '%Y-%m')", $bulan)
                ->findAll();
        } else {
            $barang = $this->barangModel->findAll();
        }
        
        // Hitung total nilai
        $totalNilaiBeli = 0;
        $totalNilaiJual = 0;
        
        foreach ($barang as $item) {
            $totalNilaiBeli += $item['harga_beli'] * $item['stok'];
            $totalNilaiJual += $item['harga_jual'] * $item['stok'];
        }
        $totalMargin = $totalNilaiJual - $totalNilaiBeli;
        
        $data = [
            'title' => 'Laporan Barang',
            'barang' => $barang,
            'jenis' => $jenis,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'totalNilaiBeli' => $totalNilaiBeli,
            'totalNilaiJual' => $totalNilaiJual,
            'totalMargin' => $totalMargin,
        ];
        
        return view('barang/laporan', $data);
    }
    
    public function printPdf()
    {
        $jenis = $this->request->getGet('jenis') ?? 'keseluruhan';
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        
        // Jika bulanan tapi bulan belum dipilih, set bulan sekarang
        if ($jenis == 'bulanan' && empty($bulan)) {
            $bulan = date('Y-m');
        }
        
        // Filter data
        if ($jenis == 'bulanan' && !empty($bulan)) {
            $barang = $this->barangModel
                ->where("DATE_FORMAT(created_at, '%Y-%m')", $bulan)
                ->orWhere("DATE_FORMAT(updated_at, '%Y-%m')", $bulan)
                ->findAll();
        } else {
            $barang = $this->barangModel->findAll();
        }
        
        // Hitung total nilai
        $totalNilaiBeli = 0;
        $totalNilaiJual = 0;
        
        foreach ($barang as $item) {
            $totalNilaiBeli += $item['harga_beli'] * $item['stok'];
            $totalNilaiJual += $item['harga_jual'] * $item['stok'];
        }
        $totalMargin = $totalNilaiJual - $totalNilaiBeli;
        
        $data = [
            'barang' => $barang,
            'jenis' => $jenis,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'totalNilaiBeli' => $totalNilaiBeli,
            'totalNilaiJual' => $totalNilaiJual,
            'totalMargin' => $totalMargin,
        ];
        
        // Load view untuk PDF
        $html = view('barang/laporan_pdf', $data);
        
        // Setup DOMPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        $options->set('isPhpEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        // Output PDF
        $filename = "Laporan_Barang_" . ($jenis == 'bulanan' && $bulan ? date('F_Y', strtotime($bulan)) : 'Keseluruhan') . "_" . date('Ymd_His') . ".pdf";
        
        $dompdf->stream($filename, [
            "Attachment" => false // false untuk preview di browser
        ]);
        
        exit();
    }
}