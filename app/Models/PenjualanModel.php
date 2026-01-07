<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_jual';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
protected $allowedFields = ['tanggal', 'kode_barang', 'qty', 'harga_jual', 'total', 'updated_at'];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'tanggal' => 'required|valid_date',
        'kode_barang' => 'required',
        'qty' => 'required|integer|greater_than[0]',
        'harga_jual' => 'required|numeric',
       // 'total' => 'required|numeric'
    ];
    
    protected $validationMessages = [
        'tanggal' => [
            'required' => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ],
        'kode_barang' => [
            'required' => 'Kode barang harus dipilih'
        ],
        'qty' => [
            'required' => 'Jumlah barang harus diisi',
            'integer' => 'Jumlah harus berupa angka',
            'greater_than' => 'Jumlah harus lebih dari 0'
        ],
        'harga_jual' => [
            'required' => 'Harga jual harus diisi',
            'numeric' => 'Harga harus berupa angka'
        ],
        'total' => [
            'required' => 'Total harus diisi',
            'numeric' => 'Total harus berupa angka'
        ]
    ];
    
    protected $skipValidation = false;
    
     // Tambahkan method untuk membuat entri kas otomatis
    public function createKasEntryFromPenjualan($penjualanData)
    {
        $kasModel = new \App\Models\KasModel();
        
        // Siapkan data untuk kas masuk
        $kasData = [
            'tanggal' => $penjualanData['tanggal'],
            'keterangan' => 'Penjualan ' . $penjualanData['kode_barang'] . ' (' . $penjualanData['qty'] . ' pcs)',
            'jenis' => 'Masuk',
            'jumlah' => $penjualanData['total'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Simpan ke tabel kas
        return $kasModel->insert($kasData);
    }
    /**
     * Mendapatkan data penjualan dengan join barang
     */
    public function getPenjualanWithBarang($search = null)
    {
        $builder = $this->db->table('penjualan p');
        $builder->select('p.*, b.nama_barang, b.kategori, b.stok');
        $builder->join('barang b', 'b.kode_barang = p.kode_barang', 'left');
        
        if ($search) {
            $builder->groupStart()
                    ->like('p.kode_barang', $search)
                    ->orLike('b.nama_barang', $search)
                    ->orLike('b.kategori', $search)
                    ->groupEnd();
        }
        
        $builder->orderBy('p.tanggal', 'DESC');
        $builder->orderBy('p.created_at', 'DESC');
        
        return $builder->get()->getResultArray();
    }
    
    /**
     * Mendapatkan data penjualan berdasarkan ID
     */
    public function getPenjualanById($id_jual)
    {
        $builder = $this->db->table('penjualan p');
        $builder->select('p.*, b.nama_barang, b.harga_beli');
        $builder->join('barang b', 'b.kode_barang = p.kode_barang', 'left');
        $builder->where('p.id_jual', $id_jual);
        
        return $builder->get()->getRowArray();
    }
    
    /**
     * Menghapus penjualan dan mengembalikan stok
     */
    public function deletePenjualan($id_jual)
    {
        $this->db->transBegin();
        
        try {
            // Ambil data penjualan
            $penjualan = $this->find($id_jual);
            
            if (!$penjualan) {
                return false;
            }
            
            // Kembalikan stok barang
            $barangModel = new \App\Models\BarangModel();
            $barang = $barangModel->where('kode_barang', $penjualan['kode_barang'])->first();
            
            if ($barang) {
                $newStok = $barang['stok'] + $penjualan['qty'];
                $barangModel->update($barang['id_barang'], ['stok' => $newStok]);
            }
            
            // Hapus penjualan
            $result = $this->delete($id_jual);
            
            $this->db->transCommit();
            return $result;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menghapus penjualan: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mendapatkan total omset
     */
    public function getTotalOmset()
    {
        $builder = $this->db->table($this->table);
        $builder->selectSum('total');
        $result = $builder->get()->getRowArray();
        
        return $result['total'] ?? 0;
    }

 public function getTotalBarangTerjual()
{
    return $this->selectSum('qty')->get()->getRow()->qty;
}

 // METHOD BARU UNTUK LAPORAN
    public function getPenjualanPerBulan($bulan, $tahun)
    {
        $builder = $this->db->table('penjualan p');
        $builder->select('p.*, b.nama_barang, b.kategori');
        $builder->join('barang b', 'p.kode_barang = b.kode_barang');
        $builder->where('MONTH(p.tanggal)', $bulan);
        $builder->where('YEAR(p.tanggal)', $tahun);
        $builder->orderBy('p.tanggal', 'DESC');
        
        return $builder->get()->getResultArray();
    }
    
    public function getTotalQtyPerBulan($bulan, $tahun)
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.qty', 'total_qty');
        $builder->where('MONTH(p.tanggal)', $bulan);
        $builder->where('YEAR(p.tanggal)', $tahun);
        
        $result = $builder->get()->getRowArray();
        return $result['total_qty'] ?? 0;
    }
    
    public function getTotalPenjualanPerBulan($bulan, $tahun)
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.total', 'total_penjualan');
        $builder->where('MONTH(p.tanggal)', $bulan);
        $builder->where('YEAR(p.tanggal)', $tahun);
        
        $result = $builder->get()->getRowArray();
        return $result['total_penjualan'] ?? 0;
    }
    
    public function getPenjualanPerBarang($kode_barang)
    {
        $builder = $this->db->table('penjualan p');
        $builder->select('p.*, b.nama_barang, b.kategori');
        $builder->join('barang b', 'p.kode_barang = b.kode_barang');
        $builder->where('p.kode_barang', $kode_barang);
        $builder->orderBy('p.tanggal', 'DESC');
        
        return $builder->get()->getResultArray();
    }
    
    public function getTotalQtyPerBarang($kode_barang)
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.qty', 'total_qty');
        $builder->where('p.kode_barang', $kode_barang);
        
        $result = $builder->get()->getRowArray();
        return $result['total_qty'] ?? 0;
    }
    
    public function getTotalPenjualanPerBarang($kode_barang)
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.total', 'total_penjualan');
        $builder->where('p.kode_barang', $kode_barang);
        
        $result = $builder->get()->getRowArray();
        return $result['total_penjualan'] ?? 0;
    }
    
    public function getTotalQty()
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.qty', 'total_qty');
        
        $result = $builder->get()->getRowArray();
        return $result['total_qty'] ?? 0;
    }
    
    public function getTotalPenjualan()
    {
        $builder = $this->db->table('penjualan p');
        $builder->selectSum('p.total', 'total_penjualan');
        
        $result = $builder->get()->getRowArray();
        return $result['total_penjualan'] ?? 0;
    }
    
    // Method untuk mendapatkan summary per bulan (untuk chart/dropdown)
    public function getBulanTahunPenjualan()
    {
        $builder = $this->db->table('penjualan p');
        $builder->select('MONTH(p.tanggal) as bulan, YEAR(p.tanggal) as tahun');
        $builder->groupBy('MONTH(p.tanggal), YEAR(p.tanggal)');
        $builder->orderBy('YEAR(p.tanggal)', 'DESC');
        $builder->orderBy('MONTH(p.tanggal)', 'DESC');
        
        return $builder->get()->getResultArray();
    }


    
    
    


}