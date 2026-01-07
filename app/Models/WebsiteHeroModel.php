<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteHeroModel extends Model
{
    protected $table = 'website_hero';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'description',
        'button1_text',
        'button1_link',
        'button2_text',
        'button2_link',
        'image',
        'is_active'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Get active hero
    public function getActiveHero()
    {
        return $this->where('is_active', 1)->first();
    }
}