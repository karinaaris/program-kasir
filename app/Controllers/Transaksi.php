<?php 
namespace App\Controllers;

use App\Models\TransaksiModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Transaksi extends BaseController
{

        // ============================
    // DASHBOARD
    // ============================
    public function dashboard()
    {
        // Hitung total data transaksi
        $totalBarang = $this->transaksiModel->countAllResults();

        // Total omzet (penjumlahan harga produksi)
        $omset = $this->transaksiModel
                ->selectSum('harga_produksi')
                ->first()['harga_produksi'];

        // Total keuntungan
        $totalKeuntungan = $omset * 0.20;

        $data = [
            'title'           => 'Dashboard Admin',
            'totalBarang'     => $totalBarang,
            'omset'           => $omset,
            'totalKeuntungan' => $totalKeuntungan
        ];

        // FILE DASHBOARD ANDA BERADA DI: app/Views/dashboard.php
        return view('dashboard', $data);
    }


    protected $transaksiModel;
    
    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Data Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksi()
        ];

        
        $keyword = $this->request->getGet('keyword');

    if ($keyword) {
        $transaksi = $this->transaksiModel->search($keyword);
    } else {
        $transaksi = $this->transaksiModel->findAll();
    }

    $data = [
        'title' => 'Data Transaksi',
        'transaksi' => $transaksi,
        'keyword' => $keyword
    ];
        
        return view('transaksi/index', $data);
    }
    
    public function tambah()
    {
        $data = [
            'title' => 'Tambah Data Transaksi',
            'validation' => \Config\Services::validation()
        ];
        
        return view('transaksi/tambah', $data);
    }
    
    public function simpan()
    {
        if (!$this->validate([
            'kode_barang' => [
                'rules' => 'required|is_unique[transaksi.kode_barang]',
                'errors' => [
                    'required' => 'Kode barang harus diisi',
                    'is_unique' => 'Kode barang sudah terdaftar'
                ]
            ],
            'nama_barang' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama barang harus diisi']
            ],
            'harga_produksi' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Harga produksi harus diisi',
                    'numeric' => 'Harga produksi harus angka'
                ]
            ]
        ])) {
            return redirect()->to('/transaksi/tambah')->withInput();
        }
        
        $this->transaksiModel->insertTransaksi([
            'kode_barang' => $this->request->getVar('kode_barang'),
            'nama_barang' => $this->request->getVar('nama_barang'),
            'seri' => $this->request->getVar('seri'),
            'harga_produksi' => $this->request->getVar('harga_produksi')
        ]);
        
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
        return redirect()->to('/transaksi');
    }
    
    public function edit($kode_barang)
    {
        $data = [
            'title' => 'Edit Data Transaksi',
            'validation' => \Config\Services::validation(),
            'transaksi' => $this->transaksiModel->getTransaksiByKode($kode_barang)
        ];
        
        return view('transaksi/edit', $data);
    }
   
public function update($kode_barang)
{
    // Ambil data lama
    $lama = $this->transaksiModel->getTransaksiByKode($kode_barang);

    // Atur aturan validasi kode barang
    $rule_kode = ($lama['kode_barang'] == $this->request->getVar('kode_barang'))
                 ? 'required'
                 : 'required|is_unique[transaksi.kode_barang]';

    // Validasi
    $valid = $this->validate([
        'kode_barang' => [
            'rules' => $rule_kode,
            'errors' => [
                'required' => 'Kode barang harus diisi',
                'is_unique' => 'Kode barang sudah terdaftar'
            ]
        ],
        'nama_barang' => [
            'rules' => 'required',
            'errors' => ['required' => 'Nama barang harus diisi']
        ],
        'harga_produksi' => [
            'rules' => 'required|numeric',
            'errors' => [
                'required' => 'Harga produksi harus diisi',
                'numeric' => 'Harga produksi harus angka'
            ]
        ]
    ]);

    if (!$valid) {
        return redirect()->to("/transaksi/edit/$kode_barang")->withInput();
    }

    // Update data
    $this->transaksiModel->updateTransaksi($kode_barang, [
        'kode_barang'     => $this->request->getVar('kode_barang'),
        'nama_barang'     => $this->request->getVar('nama_barang'),
        'seri'            => $this->request->getVar('seri'),
        'harga_produksi'  => $this->request->getVar('harga_produksi')
    ]);

    session()->setFlashdata('pesan', 'Data berhasil diubah.');
    return redirect()->to('/transaksi');
}


    public function delete($kode_barang)
    {
        $this->transaksiModel->deleteTransaksi($kode_barang);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('/transaksi');
    }
    
    public function printPdf()
    {
        $data = [
            'title' => 'Laporan Data Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksi()
        ];
        
        $html = view('transaksi/cetakpdf', $data);
        
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', ROOTPATH . 'public');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan-transaksi.pdf', ['Attachment' => false]);
    }
}