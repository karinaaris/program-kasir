<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id_beli';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['tanggal', 'kode_barang', 'qty', 'harga_beli', 'total','kode_supplier'];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'tanggal' => 'required',
        'kode_barang' => 'required',
        'qty' => 'required|numeric',
        'harga_beli' => 'required|numeric',
        'total' => 'required|numeric'
    ];
    
    protected $validationMessages = [
        'tanggal' => [
            'required' => 'Tanggal pembelian harus diisi'
        ],
        'kode_barang' => [
            'required' => 'Kode barang harus dipilih'
        ],
        'qty' => [
            'required' => 'Quantity harus diisi',
            'numeric' => 'Quantity harus berupa angka'
        ]
    ];
    
    protected $skipValidation = false;
    
    /**
     * Mendapatkan data pembelian berdasarkan ID
     */
    public function getPembelianById($id_beli)
    {
        $builder = $this->db->table('pembelian');
        $builder->select('pembelian.*, barang.nama_barang, barang.kategori, barang.stok, barang.harga_beli as harga_beli_barang');
        $builder->join('barang', 'barang.kode_barang = pembelian.kode_barang');
        $builder->where('pembelian.id_beli', $id_beli);
        return $builder->get()->getRowArray();
    }
    
    /**
     * Update stok barang setelah pembelian
     */
    public function updateStokBarang($kode_barang, $qty)
    {
        $builder = $this->db->table('barang');
        $builder->set('stok', 'stok + ' . $qty, false);
        $builder->where('kode_barang', $kode_barang);
        return $builder->update();
    }
    
    /**
     * Mengurangi stok barang saat pembelian dihapus
     */
    public function kurangiStokBarang($kode_barang, $qty)
    {
        $builder = $this->db->table('barang');
        $builder->set('stok', 'stok - ' . $qty, false);
        $builder->where('kode_barang', $kode_barang);
        return $builder->update();
    }

    /**
     * Mendapatkan data pembelian dengan barang dan supplier
     */
    public function getPembelianWithBarang()
    {
        $builder = $this->db->table('pembelian');
        $builder->select('pembelian.*, barang.nama_barang, barang.kategori, supplier.nama_supplier');
        $builder->join('barang', 'barang.kode_barang = pembelian.kode_barang');
        $builder->join('supplier', 'supplier.kode_supplier = pembelian.kode_supplier', 'left');
        $builder->orderBy('pembelian.tanggal', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan laporan pembelian dengan filter
     */
    public function getLaporanPembelian($startDate = null, $endDate = null, $supplier = null)
    {
        $builder = $this->db->table('pembelian');
        $builder->select('pembelian.*, barang.nama_barang, supplier.nama_supplier, supplier.kode_supplier as kode_supplier');
        $builder->join('barang', 'barang.kode_barang = pembelian.kode_barang');
        $builder->join('supplier', 'supplier.kode_supplier = pembelian.kode_supplier', 'left');
        
        if ($startDate && $endDate) {
            $builder->where('pembelian.tanggal >=', $startDate);
            $builder->where('pembelian.tanggal <=', $endDate);
        }
        
        if ($supplier) {
            $builder->where('pembelian.kode_supplier', $supplier);
        }
        
        $builder->orderBy('pembelian.tanggal', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan total pembelian
     */
    public function getTotalPembelian($startDate = null, $endDate = null, $supplier = null)
    {
        $builder = $this->db->table('pembelian');
        $builder->selectSum('total', 'total_pembelian');
        $builder->selectSum('qty', 'total_qty');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        if ($supplier) {
            $builder->where('kode_supplier', $supplier);
        }
        
        return $builder->get()->getRowArray();
    }
}