<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\WebsiteAboutModel;

class About extends BaseController
{
    protected $aboutModel;

    public function __construct()
    {
        $this->aboutModel = new WebsiteAboutModel();
    }

    public function index()
    {
        $data['title'] = 'About Section';
        $data['about'] = $this->aboutModel->first();

        // Jika data belum ada, buat data default
        if (!$data['about']) {
            $defaultData = [
                'section_title' => 'About Us',
                'section_subtitle' => 'Get to Know Us Better',
                'headline' => 'We Are The Best Solution For Your Business',
                'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
                'button_text' => 'Learn More',
                'button_link' => '#',
                'feature1_title' => 'Professional Team',
                'feature1_desc' => 'Our team consists of experienced professionals',
                'feature2_title' => 'Quality Service',
                'feature2_desc' => 'We provide the best service for our clients',
                'feature3_title' => '24/7 Support',
                'feature3_desc' => 'We are always ready to help you',
                'feature4_title' => 'Affordable Price',
                'feature4_desc' => 'Get the best value for your money'
            ];
            
            $this->aboutModel->insert($defaultData);
            $data['about'] = $this->aboutModel->first();
        }

        return view('website/about/index', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id');

        // Validasi
        $validation = \Config\Services::validation();
        $validation->setRules([
            'section_title' => 'required|min_length[3]|max_length[100]',
            'headline' => 'required|min_length[5]|max_length[200]',
            'description' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'section_title'   => $this->request->getPost('section_title'),
            'section_subtitle'=> $this->request->getPost('section_subtitle'),
            'headline'        => $this->request->getPost('headline'),
            'description'     => $this->request->getPost('description'),
            'button_text'     => $this->request->getPost('button_text'),
            'button_link'     => $this->request->getPost('button_link'),
            'feature1_title'  => $this->request->getPost('feature1_title'),
            'feature1_desc'   => $this->request->getPost('feature1_desc'),
            'feature2_title'  => $this->request->getPost('feature2_title'),
            'feature2_desc'   => $this->request->getPost('feature2_desc'),
            'feature3_title'  => $this->request->getPost('feature3_title'),
            'feature3_desc'   => $this->request->getPost('feature3_desc'),
            'feature4_title'  => $this->request->getPost('feature4_title'),
            'feature4_desc'   => $this->request->getPost('feature4_desc'),
        ];

        if ($this->aboutModel->update($id, $data)) {
            return redirect()->to(site_url('website/about'))->with('success', 'Data About berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data About');
        }
    }
}