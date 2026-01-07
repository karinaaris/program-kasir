<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsitePortfolioItemModel extends Model
{
    protected $table = 'website_portfolio_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'category',
        'image',
        'description',
        'sort_order',
        'is_active'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Get active items ordered by sort_order
    public function getActiveItems()
    {
        return $this->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    // Get items by category
    public function getItemsByCategory($category)
    {
        return $this->where('category', $category)
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }
}