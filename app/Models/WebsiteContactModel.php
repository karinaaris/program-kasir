<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteContactModel extends Model
{
    protected $table = 'website_contact_info';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'section_title',
        'section_subtitle',
        'address_title',
        'address_icon',
        'address_content',
        'phone_title',
        'phone_icon',
        'phone_content',
        'email_title',
        'email_icon',
        'email_content'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}