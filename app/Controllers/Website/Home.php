<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\WebsiteHeroModel;

class Home extends BaseController
{
    protected $heroModel;

    public function __construct()
    {
        $this->heroModel = new WebsiteHeroModel();
    }

    public function index()
    {
        $data['title'] = 'Home/Hero Section';
        $data['hero'] = $this->heroModel->first();

        // Jika data belum ada, buat data default
        if (!$data['hero']) {
            $defaultData = [
                'title' => 'Tampil Stylish Bersama ARS STORE',
                'description' => 'Temukan koleksi pakaian trendy, nyaman, dan berkualitas untuk menunjang gaya harian Anda. ARS STORE – pilihan tepat untuk tampil percaya diri setiap saat.',
                'button1_text' => 'Get Started',
                'button1_link' => '#about',
                'button2_text' => 'Watch Video',
                'button2_link' => 'https://www.youtube.com/watch?v=Y7f98aduVJ8',
                'image' => 'hero-img.png',
                'is_active' => 1
            ];
            
            $this->heroModel->insert($defaultData);
            $data['hero'] = $this->heroModel->first();
        }

        return view('website/home/index', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id');

        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required|min_length[5]|max_length[200]',
            'description' => 'required|min_length[10]',
            'button1_text' => 'required|min_length[2]|max_length[50]',
            'button1_link' => 'required|max_length[255]',
            'button2_text' => 'required|min_length[2]|max_length[50]',
            'button2_link' => 'required|max_length[255]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'button1_text' => $this->request->getPost('button1_text'),
            'button1_link' => $this->request->getPost('button1_link'),
            'button2_text' => $this->request->getPost('button2_text'),
            'button2_link' => $this->request->getPost('button2_link'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];

        // Handle image upload
        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            // Delete old image if exists
            $oldHero = $this->heroModel->find($id);
            if ($oldHero && $oldHero['image'] && $oldHero['image'] !== 'hero-img.png') {
                $oldImagePath = ROOTPATH . 'public/assets/img/' . $oldHero['image'];
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
            
            // Generate new filename
            $newName = $imageFile->getRandomName();
            $imageFile->move(ROOTPATH . 'public/assets/img/', $newName);
            $data['image'] = $newName;
        }

        if ($this->heroModel->update($id, $data)) {
            return redirect()->to(site_url('website/home'))->with('success', 'Hero section berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui hero section');
        }
    }
}