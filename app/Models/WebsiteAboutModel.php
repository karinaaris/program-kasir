<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteAboutModel extends Model
{
    protected $table = 'website_about';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'section_title',
        'section_subtitle',
        'headline',
        'description',
        'button_text',
        'button_link',
        'feature1_title',
        'feature1_desc',
        'feature2_title',
        'feature2_desc',
        'feature3_title',
        'feature3_desc',
        'feature4_title',
        'feature4_desc'
    ];
}
