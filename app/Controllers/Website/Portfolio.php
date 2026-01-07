<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\WebsitePortfolioModel;
use App\Models\WebsitePortfolioItemModel;

class Portfolio extends BaseController
{
    protected $portfolioModel;
    protected $portfolioItemModel;

    public function __construct()
    {
        $this->portfolioModel = new WebsitePortfolioModel();
        $this->portfolioItemModel = new WebsitePortfolioItemModel();
    }

    // ===== SECTION SETTINGS =====
    public function index()
    {
        $data['title'] = 'Portfolio Section';
        $data['portfolio'] = $this->portfolioModel->first();
        $data['items'] = $this->portfolioItemModel->getActiveItems();

        // Jika data belum ada, buat data default
        if (!$data['portfolio']) {
            $defaultData = [
                'section_title' => 'Portfolio',
                'section_subtitle' => 'Koleksi produk fashion terbaik dari ARS STORE',
                'filter_all' => 'All',
                'filter_1_label' => 'Muslimah',
                'filter_1_value' => 'filter-app',
                'filter_2_label' => 'Muslim',
                'filter_2_value' => 'filter-product',
                'filter_3_label' => 'Hijab',
                'filter_3_value' => 'filter-branding',
                'filter_4_label' => 'Anak-anak',
                'filter_4_value' => 'filter-books'
            ];
            
            $this->portfolioModel->insert($defaultData);
            $data['portfolio'] = $this->portfolioModel->first();
        }

        return view('website/portfolio/index', $data);
    }

    public function updateSection()
    {
        $id = $this->request->getPost('id');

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
            'filter_all' => $this->request->getPost('filter_all'),
            'filter_1_label' => $this->request->getPost('filter_1_label'),
            'filter_1_value' => $this->request->getPost('filter_1_value'),
            'filter_2_label' => $this->request->getPost('filter_2_label'),
            'filter_2_value' => $this->request->getPost('filter_2_value'),
            'filter_3_label' => $this->request->getPost('filter_3_label'),
            'filter_3_value' => $this->request->getPost('filter_3_value'),
            'filter_4_label' => $this->request->getPost('filter_4_label'),
            'filter_4_value' => $this->request->getPost('filter_4_value')
        ];

        if ($this->portfolioModel->update($id, $data)) {
            return redirect()->to(site_url('website/portfolio'))->with('success', 'Settings Portfolio berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui settings Portfolio');
        }
    }

    // ===== ITEM MANAGEMENT =====
    public function createItem()
    {
        $data['title'] = 'Tambah Item Portfolio';
        $data['categories'] = $this->getCategories();
        return view('website/portfolio/create_item', $data);
    }

    public function storeItem()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required|min_length[3]|max_length[100]',
            'category' => 'required',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Handle image upload
        $imageFile = $this->request->getFile('image');
        $newName = $imageFile->getRandomName();
        $imageFile->move(ROOTPATH . 'public/assets/img/portfolio/', $newName);

        $data = [
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'image' => $newName,
            'description' => $this->request->getPost('description'),
            'sort_order' => $this->request->getPost('sort_order') ?? 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];

        if ($this->portfolioItemModel->insert($data)) {
            return redirect()->to(site_url('website/portfolio'))->with('success', 'Item Portfolio berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan item Portfolio');
        }
    }

    public function editItem($id)
    {
        $data['title'] = 'Edit Item Portfolio';
        $data['item'] = $this->portfolioItemModel->find($id);
        $data['categories'] = $this->getCategories();
        
        if (!$data['item']) {
            return redirect()->to(site_url('website/portfolio'))->with('error', 'Item tidak ditemukan');
        }
        
        return view('website/portfolio/edit_item', $data);
    }

   

    public function deleteItem($id)
    {
        $item = $this->portfolioItemModel->find($id);
        if (!$item) {
            return redirect()->to(site_url('website/portfolio'))->with('error', 'Item tidak ditemukan');
        }

        // Delete image file
        if ($item['image'] && file_exists(ROOTPATH . 'public/assets/img/portfolio/' . $item['image'])) {
            unlink(ROOTPATH . 'public/assets/img/portfolio/' . $item['image']);
        }

        if ($this->portfolioItemModel->delete($id)) {
            return redirect()->to(site_url('website/portfolio'))->with('success', 'Item Portfolio berhasil dihapus');
        } else {
            return redirect()->to(site_url('website/portfolio'))->with('error', 'Gagal menghapus item Portfolio');
        }
    }

    public function toggleStatus($id)
    {
        $item = $this->portfolioItemModel->find($id);
        if (!$item) {
            return redirect()->to(site_url('website/portfolio'))->with('error', 'Item tidak ditemukan');
        }

        $newStatus = $item['is_active'] ? 0 : 1;
        $this->portfolioItemModel->update($id, ['is_active' => $newStatus]);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->to(site_url('website/portfolio'))->with('success', "Item Portfolio berhasil $statusText");
    }

    // Helper method to get categories from settings
    private function getCategories()
    {
        $portfolio = $this->portfolioModel->first();
        if (!$portfolio) return [];

        return [
            $portfolio['filter_1_value'] => $portfolio['filter_1_label'],
            $portfolio['filter_2_value'] => $portfolio['filter_2_label'],
            $portfolio['filter_3_value'] => $portfolio['filter_3_label'],
            $portfolio['filter_4_value'] => $portfolio['filter_4_label']
        ];
    }


  public function updateItem($id)
{
    $validation = \Config\Services::validation();
    $validation->setRules([
        'title' => 'required|min_length[3]|max_length[100]',
        'category' => 'required'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $item = $this->portfolioItemModel->find($id);
    if (!$item) {
        return redirect()->to(site_url('website/portfolio'))
            ->with('error', 'Item tidak ditemukan');
    }

    $data = [
        'title'       => $this->request->getPost('title'),
        'category'    => $this->request->getPost('category'),
        'description' => $this->request->getPost('description'),
        'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        'is_active'   => $this->request->getPost('is_active') ? 1 : 0
    ];

    // Upload image
    $imageFile = $this->request->getFile('image');
    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {

        if ($item['image'] && file_exists(ROOTPATH . 'public/assets/img/portfolio/' . $item['image'])) {
            unlink(ROOTPATH . 'public/assets/img/portfolio/' . $item['image']);
        }

        $newName = $imageFile->getRandomName();
        $imageFile->move(ROOTPATH . 'public/assets/img/portfolio/', $newName);
        $data['image'] = $newName;
    }

    $this->portfolioItemModel->update($id, $data);

    return redirect()->to(site_url('website/portfolio'))
        ->with('success', 'Item Portfolio berhasil diperbarui');
}

}