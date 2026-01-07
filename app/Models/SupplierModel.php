<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['kode_supplier', 'nama_supplier', 'alamat', 'telepon','email'];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'kode_supplier' => 'required|is_unique[supplier.kode_supplier]',
        'nama_supplier' => 'required',
        'telepon' => 'permit_empty|numeric',
        'email' => 'permit_empty|valid_email'
    ];
    
    protected $validationMessages = [
        'kode_supplier' => [
            'required' => 'Kode supplier harus diisi',
            'is_unique' => 'Kode supplier sudah terdaftar'
        ],
        'nama_supplier' => [
            'required' => 'Nama supplier harus diisi'
        ],
        'telepon' => [
            'numeric' => 'Telepon harus berupa angka'
        ]
    ];
    
    protected $skipValidation = false;
    
    /**
     * Mendapatkan semua supplier dengan data barang
     */
    public function getAllSupplier()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }
    
    /**
     * Mendapatkan supplier dengan pencarian
     */
    public function getSupplierBySearch($search)
    {
        if (empty($search)) {
            return $this->orderBy('created_at', 'DESC')->findAll();
        }

        return $this->like('nama_supplier', $search)
                    ->orLike('kode_supplier', $search)
                    ->orLike('telepon', $search)
                    ->orLike('alamat', $search)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    /**
     * Mendapatkan supplier dengan barang yang disuplai
     */
    public function getSupplierWithBarang()
    {
        $suppliers = $this->orderBy('nama_supplier', 'ASC')->findAll();
        
        // Load model barang
        $barangModel = new \App\Models\BarangModel();
        
        foreach ($suppliers as &$supplier) {
            $supplier['barang'] = $barangModel->where('kode_supplier', $supplier['kode_supplier'])->findAll();
        }
        
        return $suppliers;
    }
    
    /**
     * Mendapatkan supplier berdasarkan kode
     */
    public function findByKode($kode_supplier)
    {
        return $this->where('kode_supplier', $kode_supplier)->first();
    }
    
    /**
     * Mendapatkan statistik supplier
     */
    public function getSupplierStats()
    {
        $builder = $this->db->table($this->table);
        $builder->select('COUNT(*) as total_supplier');
        $query = $builder->get();
        return $query->getRowArray();
    }

    /**
     * Mendapatkan supplier dengan barang dan pembelian
     */
    public function getSupplierWithBarangAndPembelian()
    {
        $query = $this->db->table('supplier s')
            ->select('s.*, 
                     GROUP_CONCAT(DISTINCT b.kategori) as kategori_barang,
                     GROUP_CONCAT(DISTINCT b.nama_barang) as nama_barang_list,
                     COUNT(DISTINCT b.id_barang) as total_barang,
                     COUNT(DISTINCT p.id_beli) as total_pembelian')
            ->join('barang b', 'b.kode_supplier = s.kode_supplier', 'left')
            ->join('pembelian p', 'p.kode_supplier = s.kode_supplier', 'left')
            ->groupBy('s.id_supplier')
            ->orderBy('s.created_at', 'DESC')
            ->get();
        
        return $query->getResultArray();
    }
}