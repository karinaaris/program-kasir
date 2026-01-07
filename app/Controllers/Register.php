<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Register extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'session']);
    }

    // Tampilkan halaman form register
    public function index()
    {
        return view('register'); 
    }

    // Proses register
    public function save()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('password_confirm');


        if ($password !== $confirm) {
        session()->setFlashdata('error', 'Konfirmasi password tidak cocok!');
        return redirect()->back()->withInput();
    }

        // Cek apakah username sudah digunakan
        $cekUser = $this->userModel->where('username', $username)->first();

        if ($cekUser) {
            session()->setFlashdata('error', 'Username sudah digunakan!');
            return redirect()->back()->withInput();
        }

        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Simpan data
        $this->userModel->save([
            'username' => $username,
            'password' => $hashedPassword
        ]);

        // Notif sukses
        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to(base_url('/login'));
    }
}