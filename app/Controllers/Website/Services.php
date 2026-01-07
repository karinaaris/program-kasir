<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\WebsiteServicesModel;

class Services extends BaseController
{
    protected $servicesModel;

    public function __construct()
    {
        $this->servicesModel = new WebsiteServicesModel();
    }

    public function index()
    {
        $data['title'] = 'Services Section';
        $data['services'] = $this->servicesModel->first();

        // Jika data belum ada, buat data default
        if (!$data['services']) {
            $defaultData = [
                'section_title' => 'Layanan Kami',
                'section_subtitle' => 'Kemudahan dan kenyamanan berbelanja fashion di ARS STORE',
                'service1_title' => 'Penjualan Pakaian',
                'service1_icon' => 'bi bi-bag',
                'service1_description' => 'Menyediakan berbagai pilihan pakaian pria dan wanita dengan model terbaru dan kualitas terbaik.',
                'service2_title' => 'Pengiriman Cepat',
                'service2_icon' => 'bi bi-truck',
                'service2_description' => 'Melayani pengiriman ke berbagai daerah dengan proses cepat dan aman sampai tujuan.',
                'service3_title' => 'Tukar & Retur',
                'service3_icon' => 'bi bi-arrow-repeat',
                'service3_description' => 'Kemudahan penukaran atau retur produk sesuai syarat demi kepuasan pelanggan.',
                'service4_title' => 'Customer Support',
                'service4_icon' => 'bi bi-headset',
                'service4_description' => 'Tim kami siap membantu pertanyaan dan kebutuhan Anda dengan pelayanan ramah dan responsif.'
            ];
            
            $this->servicesModel->insert($defaultData);
            $data['services'] = $this->servicesModel->first();
        }

        return view('website/services/index', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id');

        // Validasi
        $validation = \Config\Services::validation();
        $validation->setRules([
            'section_title' => 'required|min_length[3]|max_length[100]',
            'section_subtitle' => 'required|min_length[5]|max_length[200]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'section_title' => $this->request->getPost('section_title'),
            'section_subtitle' => $this->request->getPost('section_subtitle'),
            'service1_title' => $this->request->getPost('service1_title'),
            'service1_icon' => $this->request->getPost('service1_icon'),
            'service1_description' => $this->request->getPost('service1_description'),
            'service2_title' => $this->request->getPost('service2_title'),
            'service2_icon' => $this->request->getPost('service2_icon'),
            'service2_description' => $this->request->getPost('service2_description'),
            'service3_title' => $this->request->getPost('service3_title'),
            'service3_icon' => $this->request->getPost('service3_icon'),
            'service3_description' => $this->request->getPost('service3_description'),
            'service4_title' => $this->request->getPost('service4_title'),
            'service4_icon' => $this->request->getPost('service4_icon'),
            'service4_description' => $this->request->getPost('service4_description')
        ];

        if ($this->servicesModel->update($id, $data)) {
            return redirect()->to(site_url('website/services'))->with('success', 'Data Services berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data Services');
        }
    }
}