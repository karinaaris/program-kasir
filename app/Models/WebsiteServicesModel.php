<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteServicesModel extends Model
{
    protected $table = 'website_services';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'section_title',
        'section_subtitle',
        'service1_title',
        'service1_icon',
        'service1_description',
        'service2_title',
        'service2_icon',
        'service2_description',
        'service3_title',
        'service3_icon',
        'service3_description',
        'service4_title',
        'service4_icon',
        'service4_description'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}