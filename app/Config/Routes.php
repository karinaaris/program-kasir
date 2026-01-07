<?php

use App\Controllers\Transaksi;
use App\Controllers\Barang;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Beranda::index'); // <— root diarahkan ke register
$routes->get('beranda', 'Beranda::index');
$routes->get('login', 'Login::index');
$routes->post('login/auth', 'Login::auth');
$routes->get('register', 'Register::index');
$routes->post('register/save', 'Register::save');
$routes->get('forgot', 'Transaksi::forgot');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard/chart-data', 'Dashboard::getChartData');




// Routes untuk Transaksi
// $routes->get('/', 'Transaksi::index');
// $routes->get('/transaksi', 'Transaksi::index');
// $routes->get('/transaksi/index', 'Transaksi::index');
// $routes->get('/transaksi/tambah', 'Transaksi::tambah');
// $routes->post('/transaksi/simpan', 'Transaksi::simpan');
// $routes->get('/transaksi/edit/(:any)', 'Transaksi::edit/$1');
// $routes->post('/transaksi/update/(:any)', 'Transaksi::update/$1');
// $routes->delete('/transaksi/delete/(:any)', 'Transaksi::delete/$1');
// $routes->get('/transaksi/printPdf', 'Transaksi::printPdf');



// Barang routes
$routes->get('/barang', 'Barang::index');                       // halaman daftar barang
$routes->get('/barang/index', 'Barang::index');                 // alternatif url
$routes->get('/barang/create', 'Barang::create');               // form tambah
$routes->post('/barang/store', 'Barang::store');
$routes->post('barang/update/(:num)', 'Barang::update/$1');                // proses simpan

// PERBAIKAN: Gunakan (:num) untuk parameter ID
$routes->get('barang/edit/(:num)', 'Barang::edit/$1');
$routes->put('barang/update/(:num)', 'Barang::update/$1');
$routes->delete('barang/delete/(:num)', 'Barang::delete/$1');
$routes->match(['get','post'], '/barang/search', 'Barang::search'); // pencarian barang
 $routes->get('/barang/laporan', 'Barang::laporan');
$routes->get('/barang/printPdf', 'Barang::printPdf');
$routes->get('barang/laporan', 'Barang::laporan');
$routes->get('barang/print-pdf', 'Barang::printPdf');
$routes->get('barang', 'Barang::index');


// ==================== ROUTES PEMBELIAN ====================
$routes->get('/pembelian', 'Pembelian::index');
$routes->get('/pembelian/index', 'Pembelian::index');
$routes->get('/pembelian/create', 'Pembelian::create');
$routes->post('/pembelian/store', 'Pembelian::store');
$routes->get('/pembelian/edit/(:num)', 'Pembelian::edit/$1');
$routes->post('/pembelian/update/(:num)', 'Pembelian::update/$1');
// Tambahkan route PUT
$routes->put('/pembelian/update/(:num)', 'Pembelian::update/$1');
$routes->get('/pembelian/delete/(:num)', 'Pembelian::delete/$1');
$routes->delete('/pembelian/delete/(:num)', 'Pembelian::delete/$1'); 
$routes->match(['get','post'], '/pembelian/search', 'Pembelian::search');
// Routes untuk laporan pembelian
$routes->get('pembelian/laporan', 'Pembelian::laporan');
$routes->get('pembelian/generateLaporan', 'Pembelian::generateLaporan');
$routes->get('pembelian/cetakLaporan', 'Pembelian::cetakLaporan');

// Routes untuk Penjualan
$routes->get('penjualan', 'Penjualan::index');
$routes->get('/penjualan/index', 'Penjualan::index');
$routes->get('penjualan/create', 'Penjualan::create');
$routes->post('penjualan/store', 'Penjualan::store');
$routes->get('penjualan/edit/(:num)', 'Penjualan::edit/$1');
$routes->post('penjualan/update/(:num)', 'Penjualan::update/$1');
$routes->get('penjualan/delete/(:num)', 'Penjualan::delete/$1');
$routes->get('penjualan/printPdf', 'Penjualan::printPdf');

$routes->get('penjualan/laporan', 'Penjualan::laporan');
$routes->get('penjualan/printPdf', 'Penjualan::printPdf');



// Tambahkan route PUT
$routes->put('/penjualan/update/(:num)', 'Penjualan::update/$1');
$routes->get('/penjualan/delete/(:num)', 'Penjualan::delete/$1');
$routes->delete('/penjualan/delete/(:num)', 'Penjualan::delete/$1'); 
$routes->match(['get','post'], '/penjualan/search', 'Penjualan::search');


// Routes untuk Kas
$routes->get('kas', 'Kas::index');
$routes->get('/kas/index', 'Kas::index');
$routes->get('kas/create', 'Kas::create');
$routes->post('kas/store', 'Kas::store');
$routes->get('kas/edit/(:num)', 'Kas::edit/$1');
$routes->post('kas/update/(:num)', 'Kas::update/$1');
$routes->put('kas/update/(:num)', 'Kas::update/$1');

$routes->delete('kas/delete/(:num)', 'Kas::delete/$1');
$routes->get('kas/printPdf', 'Kas::printPdf');
$routes->get('kas/laporan', 'Kas::laporan');
$routes->get('kas/syncPenjualan', 'Kas::syncPenjualan');
$routes->get('kas/laporan_pdf_tahunan', 'KasController::printPdfTahunan');


// app/Config/Routes.php


$routes->get('laporan/laba-rugi', 'LaporanController::labaRugi');
$routes->get('laporan/cetak-laba-rugi-pdf', 'LaporanController::cetakLabaRugiPdf');
$routes->get('laporan/download-laba-rugi-pdf', 'LaporanController::downloadLabaRugiPdf');
$routes->get('laporan/detail', 'LaporanController::detail');


// Tambahkan routes untuk supplier
$routes->get('supplier', 'Supplier::index');
$routes->get('/supplier', 'Supplier::index');
$routes->get('/supplier/index', 'Supplier::index');
$routes->get('/supplier/create', 'Supplier::create');
$routes->post('/supplier/store', 'Supplier::store');
$routes->get('/supplier/edit/(:num)', 'Supplier::edit/$1');
$routes->post('/supplier/update/(:num)', 'Supplier::update/$1');
$routes->put('supplier/update/(:num)', 'Supplier::update/$1');

$routes->delete('/supplier/delete/(:num)', 'Supplier::delete/$1');
$routes->get('/supplier/json', 'Supplier::getSupplierJson');

$routes->get('supplier/detail/(:num)', 'Supplier::detail/$1');
$routes->get('supplier/get/(:any)', 'Supplier::getByKode/$1');


// Website Home/Hero Routes
$routes->group('website/home', function($routes) {
    $routes->get('/', 'Website\Home::index');
    $routes->post('update', 'Website\Home::update');
});

//About
$routes->group('website', function ($routes) {
    $routes->get('about', 'Website\About::index');
    $routes->get('about/index', 'Website\About::index');
    $routes->post('about/update', 'Website\About::update');
      
});

// Website Services Routes
$routes->group('website', function($routes) {
    $routes->get('services', 'Website\Services::index');
    $routes->post('services/update', 'Website\Services::update');
});

// Website Portfolio Routes
$routes->group('website/portfolio', function($routes) {
    // Section settings
    $routes->get('/', 'Website\Portfolio::index');
    $routes->post('update-section', 'Website\Portfolio::updateSection');
    
    // Items CRUD
    $routes->get('create', 'Website\Portfolio::createItem');
    $routes->post('store-item', 'Website\Portfolio::storeItem');
    $routes->get('edit/(:num)', 'Website\Portfolio::editItem/$1');
    $routes->post('update/(:num)', 'Website\Portfolio::updateItem/$1');
    $routes->delete('delete/(:num)', 'Website\Portfolio::deleteItem/$1');
    $routes->get('toggle-status/(:num)', 'Website\Portfolio::toggleStatus/$1');

    // Items CRUD - perbaikan untuk PUT method
    $routes->get('create', 'Website\Portfolio::createItem');
    $routes->post('store-item', 'Website\Portfolio::storeItem');
    $routes->get('edit/(:num)', 'Website\Portfolio::editItem/$1');
 $routes->post('update/(:num)', 'Website\Portfolio::updateItem/$1');
    $routes->delete('delete/(:num)', 'Website\Portfolio::deleteItem/$1');
    $routes->get('toggle-status/(:num)', 'Website\Portfolio::toggleStatus/$1');
});

// Website Contact Routes
$routes->group('website/contact', function($routes) {
    // Section settings
    $routes->get('/', 'Website\Contact::index');
    $routes->post('update-section', 'Website\Contact::updateSection');
    
    // Messages management
    $routes->get('messages', 'Website\Contact::messages');
    $routes->get('message/(:num)', 'Website\Contact::viewMessage/$1');
    $routes->delete('delete-message/(:num)', 'Website\Contact::deleteMessage/$1');
    $routes->get('mark-as-read/(:num)', 'Website\Contact::markAsRead/$1');
    $routes->get('mark-as-replied/(:num)', 'Website\Contact::markAsReplied/$1');
    $routes->post('reply/(:num)', 'Website\Contact::replyMessage/$1');
    
    // Frontend contact form submit (AJAX)
    $routes->post('submit', 'Website\Contact::submitMessage');
});

