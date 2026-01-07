<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsitePortfolioModel extends Model
{
    protected $table = 'website_portfolio';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'section_title',
        'section_subtitle',
        'filter_all',
        'filter_1_label',
        'filter_1_value',
        'filter_2_label',
        'filter_2_value',
        'filter_3_label',
        'filter_3_value',
        'filter_4_label',
        'filter_4_value'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}