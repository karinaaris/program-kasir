<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\WebsiteContactModel;
use App\Models\WebsiteContactMessageModel;

class Contact extends BaseController
{
    protected $contactModel;
    protected $contactMessageModel;

    public function __construct()
    {
        $this->contactModel = new WebsiteContactModel();
        $this->contactMessageModel = new WebsiteContactMessageModel();
    }

    // ===== SECTION SETTINGS =====
    public function index()
    {
        $data['title'] = 'Contact Section';
        $data['contact'] = $this->contactModel->first();
        $data['unreadCount'] = $this->contactMessageModel->getUnreadCount();
        $data['recentMessages'] = $this->contactMessageModel->getRecentMessages(5);

        // Jika data belum ada, buat data default
        if (!$data['contact']) {
            $defaultData = [
                'section_title' => 'Hubungi Kami',
                'section_subtitle' => 'Silakan hubungi ARS STORE untuk pertanyaan, pemesanan, atau kerja sama',
                'address_title' => 'Alamat Toko',
                'address_icon' => 'bi bi-geo-alt',
                'address_content' => 'ARS STORE – Jl. Raya Fashion No. 12, Kota Anda',
                'phone_title' => 'WhatsApp / Telepon',
                'phone_icon' => 'bi bi-telephone',
                'phone_content' => '+62 812-3456-7890',
                'email_title' => 'Email',
                'email_icon' => 'bi bi-envelope',
                'email_content' => 'arsstore@gmail.com'
            ];
            
            $this->contactModel->insert($defaultData);
            $data['contact'] = $this->contactModel->first();
        }

        return view('website/contact/index', $data);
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
            'address_title' => $this->request->getPost('address_title'),
            'address_icon' => $this->request->getPost('address_icon'),
            'address_content' => $this->request->getPost('address_content'),
            'phone_title' => $this->request->getPost('phone_title'),
            'phone_icon' => $this->request->getPost('phone_icon'),
            'phone_content' => $this->request->getPost('phone_content'),
            'email_title' => $this->request->getPost('email_title'),
            'email_icon' => $this->request->getPost('email_icon'),
            'email_content' => $this->request->getPost('email_content')
        ];

        if ($this->contactModel->update($id, $data)) {
            return redirect()->to(site_url('website/contact'))->with('success', 'Contact section berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui contact section');
        }
    }

    // ===== MESSAGES MANAGEMENT =====
    public function messages()
    {
        $data['title'] = 'Contact Messages';
        $data['messages'] = $this->contactMessageModel->getMessagesPaginated(20);
        $data['pager'] = $this->contactMessageModel->pager;
        $data['unreadCount'] = $this->contactMessageModel->getUnreadCount();

        return view('website/contact/messages', $data);
    }

    public function viewMessage($id)
    {
        $message = $this->contactMessageModel->find($id);
        if (!$message) {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Pesan tidak ditemukan');
        }

        // Mark as read
        if ($message['is_read'] == 0) {
            $this->contactMessageModel->update($id, ['is_read' => 1]);
            $message['is_read'] = 1;
        }

        $data['title'] = 'Detail Pesan';
        $data['message'] = $message;

        return view('website/contact/view_message', $data);
    }

    public function deleteMessage($id)
    {
        $message = $this->contactMessageModel->find($id);
        if (!$message) {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Pesan tidak ditemukan');
        }

        if ($this->contactMessageModel->delete($id)) {
            return redirect()->to(site_url('website/contact/messages'))->with('success', 'Pesan berhasil dihapus');
        } else {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Gagal menghapus pesan');
        }
    }

    public function markAsRead($id)
    {
        $message = $this->contactMessageModel->find($id);
        if (!$message) {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Pesan tidak ditemukan');
        }

        $this->contactMessageModel->update($id, ['is_read' => 1]);
        return redirect()->back()->with('success', 'Pesan ditandai sebagai telah dibaca');
    }

    public function markAsReplied($id)
    {
        $message = $this->contactMessageModel->find($id);
        if (!$message) {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Pesan tidak ditemukan');
        }

        $data = [
            'is_replied' => 1,
            'replied_at' => date('Y-m-d H:i:s'),
            'replied_by' => session()->get('user_id') // Sesuaikan dengan session login Anda
        ];

        $this->contactMessageModel->update($id, $data);
        return redirect()->back()->with('success', 'Pesan ditandai sebagai telah dibalas');
    }

    public function replyMessage($id)
    {
        $message = $this->contactMessageModel->find($id);
        if (!$message) {
            return redirect()->to(site_url('website/contact/messages'))->with('error', 'Pesan tidak ditemukan');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'reply_message' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $replyMessage = $this->request->getPost('reply_message');
        
        // Here you would typically send the email reply
        // $this->sendEmailReply($message['email'], $message['subject'], $replyMessage);
        
        $data = [
            'is_replied' => 1,
            'replied_at' => date('Y-m-d H:i:s'),
            'replied_by' => session()->get('user_id'),
            'replied_message' => $replyMessage
        ];

        $this->contactMessageModel->update($id, $data);
        return redirect()->back()->with('success', 'Balasan berhasil dikirim dan disimpan');
    }

    // ===== FRONTEND CONTACT FORM SUBMIT =====
    public function submitMessage()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Method not allowed']);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
            'subject' => 'required|min_length[5]|max_length[200]',
            'message' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];

        if ($this->contactMessageModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi ARS STORE!'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.'
            ]);
        }
    }
}