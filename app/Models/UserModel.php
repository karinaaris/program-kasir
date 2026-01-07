<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Tabel user
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'created_at'];
    protected $returnType = 'array';

    // ▼▼▼ TAMBAHAN BUAT HASH OTOMATIS ▼▼▼

    // Ini bilang ke CI4, "Sebelum insert, jalanin 'hashPassword' dulu"
    

    /**
     * Fungsi ini dijalanin otomatis sama $beforeInsert/Update
     * Dia ngambil data, nge-hash passwordnya, terus balikin data
     */
    protected function hashPassword(array $data)
    {
        // Cek apakah ada field 'password' di data yang dikirim
        if (!isset($data['data']['password'])) {
            return $data; // Kalo nggak ada, (misal update nama doang), yaudah balikin
        }

        // Kalo ada, hash passwordnya
        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);

        // Balikin data yang passwordnya udah di-hash
        return $data;
    }
    // ▲▲▲ SELESAI TAMBAHAN ▲▲▲


    /**
     * Cek login berdasarkan username
     * (Fungsi ini biarin aja, udah bener)
     */
    public function cekLogin($username)
        {
    return $this->where('username', $username)->first();
        }
}