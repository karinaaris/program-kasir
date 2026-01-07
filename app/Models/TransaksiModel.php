<?php 
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'kode_barang';
    protected $allowedFields = ['kode_barang', 'nama_barang', 'seri', 'harga_produksi'];
    protected $returnType = 'array';
    
    public function getTransaksi()
    {
        return $this->findAll();
    }
    
    public function getTransaksiByKode($kode_barang)
    {
        return $this->where('kode_barang', $kode_barang)->first();
    }
    
    public function insertTransaksi($data)
    {
        return $this->insert($data);
    }
    
    public function updateTransaksi($kode_barang, $data)
    {
        return $this->update($kode_barang, $data);
    }
    
    public function deleteTransaksi($kode_barang)
    {
        return $this->delete($kode_barang);
    }

    public function search($keyword)
{
    return $this->table('transaksi')
        ->like('kode_barang', $keyword)
        ->orLike('nama_barang', $keyword)
        ->get()
        ->getResultArray();
}
}