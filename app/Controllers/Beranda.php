<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\WebsiteAboutModel;
use App\Models\WebsiteServicesModel;
use App\Models\WebsitePortfolioModel;
use App\Models\WebsitePortfolioItemModel;
use App\Models\WebsiteContactModel;
use App\Models\WebsiteHeroModel;

class Beranda extends BaseController
{
    protected $aboutModel;
    protected $servicesModel;
    protected $portfolioModel;
    protected $portfolioItemModel;
    protected $contactModel;
    protected $heroModel;
    
    public function __construct()
    {
        $this->aboutModel = new WebsiteAboutModel();
        $this->servicesModel = new WebsiteServicesModel();
        $this->portfolioModel = new WebsitePortfolioModel();
        $this->portfolioItemModel = new WebsitePortfolioItemModel();
        $this->contactModel = new WebsiteContactModel();
        $this->heroModel = new WebsiteHeroModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Beranda - ARS STORE',
            'hero' => $this->heroModel->getActiveHero(),
            'about' => $this->aboutModel->first(),
            'services' => $this->servicesModel->first(),
            'portfolio' => $this->portfolioModel->first(),
            'portfolio_items' => $this->portfolioItemModel->getActiveItems(),
            'contact' => $this->contactModel->first()
        ];
        
        return view('beranda/index', $data);
    }
}