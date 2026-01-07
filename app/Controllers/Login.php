<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Login extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new userModel();
        helper(['form', 'session']);
    }

    public function index()
    {
        return view('login'); 
    }

  public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // cari user di database
        $user = $this->userModel->where('username', $username)->first();

        // cek user ada atau tidak
        if ($user) {

            // cek password
            if (password_verify($password, $user['password'])) {

                // SET SESSION → inilah yang membuat user "login"
                session()->set([
                    'logged_in' => true,
                    'username'  => $user['username'],
                    'user_id'   => $user['id']   // opsional kalau butuh
                ]);

                // langsung masuk dashboard
                return redirect()->to('/dashboard');
            }
        }

        // jika gagal login
        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    
   
}