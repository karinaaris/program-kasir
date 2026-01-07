<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['kode_barang', 'nama_barang', 'kategori', 'harga_beli', 'harga_jual', 'stok','kode_supplier'];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules untuk insert
    protected $validationRules = [
        'kode_barang' => 'required|is_unique[barang.kode_barang]',
        'nama_barang' => 'required',
        'kategori' => 'required',
        'harga_beli' => 'required|numeric',
        'harga_jual' => 'required|numeric',
        'stok' => 'required|integer'
    ];
    
    protected $validationMessages = [
        'kode_barang' => [
            'required' => 'Kode barang harus diisi',
            'is_unique' => 'Kode barang sudah terdaftar'
        ],
        'nama_barang' => [
            'required' => 'Nama barang harus diisi'
        ],
        'kategori' => [
            'required' => 'Kategori harus dipilih'
        ],
        'stok' => [
            'required' => 'Stok harus diisi',
            'integer' => 'Stok harus berupa angka bulat'
        ]
    ];
    
    protected $skipValidation = false;
    
    public function updateStok($id_barang, $qty, $type = 'penjualan')
    {
        $barang = $this->find($id_barang);
        if (!$barang) {
            return false;
        }
        
        if ($type === 'pembelian') {
            $newStok = $barang['stok'] + $qty;
        } else {
            $newStok = $barang['stok'] - $qty;
        }
        
        return $this->update($id_barang, ['stok' => $newStok]);
    }

    public function findByKode($kode_barang)
    {
        return $this->where('kode_barang', $kode_barang)->first();
    }

    public function deleteBarang($kode_barang)
    {
        $barang = $this->where('kode_barang', $kode_barang)->first();
        return $barang ? $this->delete($barang['id_barang']) : false;
    }

    public function getBarangBySearch($search)
    {
        if (empty($search)) {
            return $this->findAll();
        }

        return $this->like('nama_barang', $search)
                    ->orLike('kode_barang', $search)
                    ->orLike('kategori', $search)
                    ->findAll();
    }

 // Fungsi untuk update stok dengan parameter yang jelas
public function updateStokBarang($kode_barang, $qty, $jenis = 'pembelian')
{
    $barang = $this->where('kode_barang', $kode_barang)->first();
    if (!$barang) {
        return false;
    }

    $stokSekarang = (int)$barang['stok'];

    if ($jenis === 'pembelian') {
        $newStok = $stokSekarang + $qty; // Pembelian = stok bertambah
    } elseif ($jenis === 'penjualan') {
        $newStok = $stokSekarang - $qty; // Penjualan = stok berkurang
     
        // Pastikan stok tidak negatif
    if ($newStok < 0) {
        $newStok = 0;
     }
    } else {
        return false;
        //$newStok = $barang['stok']; // Default tidak berubah
    }
    
   
    
    return $this->update($barang['id_barang'], ['stok' => $newStok]);
}

// Fungsi khusus untuk menambah stok (pembelian)
public function tambahStok($kode_barang, $qty)
{
    $barang = $this->where('kode_barang', $kode_barang)->first();
    if (!$barang) {
        return false;
    }
    
    $newStok = $barang['stok'] + $qty;
    return $this->update($barang['id_barang'], ['stok' => $newStok]);
}

/**
 * Kurangi stok barang (untuk penjualan)
 */
public function kurangiStokBarang($kode_barang, $qty)
{
    $barang = $this->where('kode_barang', $kode_barang)->first();
    if (!$barang) {
        return false;
    }
    
    $newStok = $barang['stok'] - $qty;
    
    // Cegah stok negatif
    if ($newStok < 0) {
        $newStok = 0;
    }
    
    return $this->update($barang['id_barang'], ['stok' => $newStok]);
}

   public function find($id = null)
    {

        return parent::find($id);
    }

    public function getTotalStok()
    {
        // Menjumlahkan semua kolom 'stok' di tabel 'barang'
        $builder = $this->db->table($this->table);
        $builder->selectSum('stok', 'total_stok');
        $query = $builder->get();
        $result = $query->getRow();

        // Mengembalikan nilai total stok, default 0 jika null
        return $result->total_stok ?? 0;
    }

// Tambahkan method ini ke BarangModel.php
public function getBarangWithSupplier()
{
    $builder = $this->db->table('barang');
    $builder->select('barang.*, supplier.nama_supplier');
    $builder->join('supplier', 'supplier.kode_supplier = barang.kode_supplier', 'left');
    return $builder->get()->getResultArray();
}

public function getBarangByIdWithSupplier($id_barang)
{
    $builder = $this->db->table('barang');
    $builder->select('barang.*, supplier.nama_supplier, supplier.kode_supplier as kode_supplier_detail');
    $builder->join('supplier', 'supplier.kode_supplier = barang.kode_supplier', 'left');
    $builder->where('barang.id_barang', $id_barang);
    return $builder->get()->getRowArray();
}


}



