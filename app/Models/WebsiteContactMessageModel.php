<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteContactMessageModel extends Model
{
    protected $table = 'website_contact_messages';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'subject',
        'message',
        'ip_address',
        'user_agent',
        'is_read',
        'is_replied',
        'replied_at',
        'replied_by',
        'replied_message'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    
    // Get unread messages count
    public function getUnreadCount()
    {
        return $this->where('is_read', 0)->countAllResults();
    }
    
    // Get recent messages
    public function getRecentMessages($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
    
    // Get messages with pagination
    public function getMessagesPaginated($perPage = 20)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }
}