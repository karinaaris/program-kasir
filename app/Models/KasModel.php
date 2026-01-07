<?php

namespace App\Models;

use CodeIgniter\Model;

class KasModel extends Model
{
    protected $table = 'kas';
    protected $primaryKey = 'id_kas';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['tanggal', 'keterangan', 'jenis', 'jumlah', 'updated_at'];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'tanggal' => 'required|valid_date',
        'keterangan' => 'required',
        'jenis' => 'required|in_list[Masuk,Keluar]',
        'jumlah' => 'required|numeric|greater_than[0]'
    ];
    
    protected $validationMessages = [
        'tanggal' => [
            'required' => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ],
        'keterangan' => [
            'required' => 'Keterangan harus diisi'
        ],
        'jenis' => [
            'required' => 'Jenis transaksi harus dipilih',
            'in_list' => 'Jenis transaksi harus Masuk atau Keluar'
        ],
        'jumlah' => [
            'required' => 'Jumlah harus diisi',
            'numeric' => 'Jumlah harus berupa angka',
            'greater_than' => 'Jumlah harus lebih dari 0'
        ]
    ];
    
    protected $skipValidation = false;
    
    /**
     * Mendapatkan data kas dengan filter
     */
    public function getKasData($search = null, $startDate = null, $endDate = null, $jenis = null)
    {
        $builder = $this->builder();
        
        if ($search) {
            $builder->like('keterangan', $search);
        }
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        } elseif ($startDate) {
            $builder->where('tanggal', $startDate);
        }
        
        if ($jenis && in_array($jenis, ['Masuk', 'Keluar'])) {
            $builder->where('jenis', $jenis);
        }
        
        $builder->orderBy('tanggal', 'DESC');
        $builder->orderBy('created_at', 'DESC');
        
        return $builder->get()->getResultArray();
    }
    
    /**
     * Mendapatkan total kas masuk
     */
    public function getTotalMasuk($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where('jenis', 'Masuk');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['jumlah'] ?? 0;
    }
    
    /**
     * Mendapatkan total kas keluar
     */
    public function getTotalKeluar($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where('jenis', 'Keluar');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['jumlah'] ?? 0;
    }
    
    /**
     * Mendapatkan saldo kas
     */
    public function getSaldoKas($startDate = null, $endDate = null)
    {
        $totalMasuk = $this->getTotalMasuk($startDate, $endDate);
        $totalKeluar = $this->getTotalKeluar($startDate, $endDate);
        return $totalMasuk - $totalKeluar;
    }
    
    /**
     * Mendapatkan statistik kas per bulan
     */
    public function getStatistikPerBulan($tahun = null)
    {
        if (!$tahun) {
            $tahun = date('Y');
        }
        
        $builder = $this->builder();
        $builder->select("DATE_FORMAT(tanggal, '%Y-%m') as bulan, 
                         SUM(CASE WHEN jenis = 'Masuk' THEN jumlah ELSE 0 END) as total_masuk,
                         SUM(CASE WHEN jenis = 'Keluar' THEN jumlah ELSE 0 END) as total_keluar");
        $builder->where("YEAR(tanggal)", $tahun);
        $builder->groupBy("DATE_FORMAT(tanggal, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan total penjualan per periode
     */
    public function getTotalPenjualan($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where('jenis', 'Masuk');
        $builder->like('keterangan', 'Penjualan', 'after');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['jumlah'] ?? 0;
    }

    /**
     * Mendapatkan total pembelian per periode
     */
    public function getTotalPembelian($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where('jenis', 'Keluar');
        $builder->like('keterangan', 'Pembelian', 'after');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['jumlah'] ?? 0;
    }

    /**
     * Mendapatkan data penjualan dari kas
     */
    public function getDataPenjualan($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->where('jenis', 'Masuk');
        $builder->like('keterangan', 'Penjualan', 'after');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $builder->orderBy('tanggal', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan data pembelian dari kas
     */
    public function getDataPembelian($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->where('jenis', 'Keluar');
        $builder->like('keterangan', 'Pembelian', 'after');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal >=', $startDate);
            $builder->where('tanggal <=', $endDate);
        }
        
        $builder->orderBy('tanggal', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan total masuk per tahun
     */
    public function getTotalMasukPerTahun($tahun)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where("YEAR(tanggal)", $tahun);
        $builder->where('jenis', 'Masuk');
        
        $result = $builder->get()->getRow();
        return $result ? ($result->jumlah ?? 0) : 0;
    }

    /**
     * Mendapatkan total keluar per tahun
     */
    public function getTotalKeluarPerTahun($tahun)
    {
        $builder = $this->builder();
        $builder->selectSum('jumlah');
        $builder->where("YEAR(tanggal)", $tahun);
        $builder->where('jenis', 'Keluar');
        
        $result = $builder->get()->getRow();
        return $result ? ($result->jumlah ?? 0) : 0;
    }
}