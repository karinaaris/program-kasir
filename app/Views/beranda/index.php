
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>ARS STORE</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?=base_url('assets');?>/img/ars.jpg" rel="icon">
  <link href="<?=base_url('assets');?>/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?=base_url('assets');?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?=base_url('assets');?>/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?=base_url('assets');?>/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?=base_url('assets');?>/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?=base_url('assets');?>/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?=base_url('assets');?>/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Vesperr
  * Template URL: https://bootstrapmade.com/vesperr-free-bootstrap-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="<?=base_url('assets');?>/img/logo.png" alt=""> -->
        <h1 class="sitename">ARS STORE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home<br></a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
            <ul>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="<?= base_url('login') ?>">Get Started</a>

    </div>
  </header>

  <main class="main">

    <?php
// Data hero dari controller
$heroData = isset($hero) ? $hero : [];

// Jika tidak ada data atau hero tidak aktif, gunakan default
if(empty($heroData) || (isset($heroData['is_active']) && $heroData['is_active'] == 0)) {
    $heroData = [
        'title' => 'Tampil Stylish Bersama ARS STORE',
        'description' => 'Temukan koleksi pakaian trendy, nyaman, dan berkualitas untuk menunjang gaya harian Anda. ARS STORE – pilihan tepat untuk tampil percaya diri setiap saat.',
        'button1_text' => 'Get Started',
        'button1_link' => '#about',
        'button2_text' => 'Watch Video',
        'button2_link' => 'https://www.youtube.com/watch?v=Y7f98aduVJ8',
        'image' => 'hero-img.png'
    ];
}
?>

<!-- Hero Section -->
<section id="hero" class="hero section">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                <h1><?= esc($heroData['title']) ?></h1>
                <p><?= nl2br(esc($heroData['description'])) ?></p>
                <div class="d-flex">
                    <a href="<?= esc($heroData['button1_link']) ?>" class="btn-get-started">
                        <?= esc($heroData['button1_text']) ?>
                    </a>
                    
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 hero-img">
                <?php if(isset($heroData['image'])): ?>
                    <img src="<?= base_url('assets/img/' . esc($heroData['image'])) ?>" 
                         class="img-fluid animated" 
                         alt="<?= esc($heroData['title']) ?>">
                <?php else: ?>
                    <img src="<?= base_url('assets/img/hero-img.png') ?>" 
                         class="img-fluid animated" 
                         alt="Hero Image">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!-- /Hero Section -->



    <!-- Clients Section -->
    <section id="clients" class="clients section light-background">

      <div class="container" data-aos="fade-up">

        <div class="row gy-4">

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-1.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-2.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-3.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-4.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-5.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="<?=base_url('assets');?>/img/clients/client-6.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

        </div>

      </div>

    </section><!-- /Clients Section -->

    <!-- About Section -->
<section id="about" class="about section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <?php
    // Ambil data About dari controller
    $aboutData = isset($about) ? $about : [];
    
    // Jika tidak ada data, gunakan default
    if(empty($aboutData)) {
        $aboutData = [
            'section_title' => 'About ARS STORE',
            'section_subtitle' => 'Pusat fashion kekinian dengan kualitas terbaik dan harga terjangkau',
            'headline' => 'Fashion Stylish untuk Semua Kalangan',
            'description' => 'ARS STORE adalah toko pakaian yang menyediakan berbagai pilihan busana pria dan wanita dengan desain modern, nyaman dipakai, dan selalu mengikuti tren terbaru. Kami berkomitmen memberikan produk berkualitas dengan harga yang bersahabat.',
            'button_text' => 'Lihat Koleksi',
            'button_link' => '#produk'
        ];
    }
    ?>
    <h2><?= esc($aboutData['section_title'] ?? 'About ARS STORE') ?></h2>
    <p><?= esc($aboutData['section_subtitle'] ?? 'Pusat fashion kekinian dengan kualitas terbaik dan harga terjangkau') ?></p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="row gy-5">

      <div class="content col-xl-5 d-flex flex-column" data-aos="fade-up" data-aos-delay="100">
        <h3><?= esc($aboutData['headline'] ?? 'Fashion Stylish untuk Semua Kalangan') ?></h3>
        <p><?= esc($aboutData['description'] ?? 'ARS STORE adalah toko pakaian yang menyediakan berbagai pilihan busana pria dan wanita dengan desain modern, nyaman dipakai, dan selalu mengikuti tren terbaru. Kami berkomitmen memberikan produk berkualitas dengan harga yang bersahabat.') ?></p>
        
        <?php if(!empty($aboutData['button_text'])): ?>
        <a href="<?= esc($aboutData['button_link'] ?? '#produk') ?>" class="about-btn align-self-center align-self-xl-start">
          <span><?= esc($aboutData['button_text']) ?></span> <i class="bi bi-chevron-right"></i>
        </a>
        <?php endif; ?>
      </div>

      <div class="col-xl-7" data-aos="fade-up" data-aos-delay="200">
        <div class="row gy-4">

          <!-- Feature 1 -->
          <div class="col-md-6 icon-box position-relative">
            <i class="bi bi-bag-check"></i>
            <?php if(!empty($aboutData['feature1_title'])): ?>
            <h4><a href="" class="stretched-link"><?= esc($aboutData['feature1_title']) ?></a></h4>
            <p><?= esc($aboutData['feature1_desc'] ?? '') ?></p>
            <?php else: ?>
            <h4><a href="" class="stretched-link">Produk Berkualitas</a></h4>
            <p>Setiap produk dipilih dengan bahan terbaik agar nyaman digunakan dan tahan lama.</p>
            <?php endif; ?>
          </div><!-- Icon-Box -->

          <!-- Feature 2 -->
          <div class="col-md-6 icon-box position-relative">
            <i class="bi bi-stars"></i>
            <?php if(!empty($aboutData['feature2_title'])): ?>
            <h4><a href="" class="stretched-link"><?= esc($aboutData['feature2_title']) ?></a></h4>
            <p><?= esc($aboutData['feature2_desc'] ?? '') ?></p>
            <?php else: ?>
            <h4><a href="" class="stretched-link">Desain Kekinian</a></h4>
            <p>Koleksi kami selalu mengikuti tren fashion terbaru untuk menunjang penampilan Anda.</p>
            <?php endif; ?>
          </div><!-- Icon-Box -->

          <!-- Feature 3 -->
          <div class="col-md-6 icon-box position-relative">
            <i class="bi bi-cash-coin"></i>
            <?php if(!empty($aboutData['feature3_title'])): ?>
            <h4><a href="" class="stretched-link"><?= esc($aboutData['feature3_title']) ?></a></h4>
            <p><?= esc($aboutData['feature3_desc'] ?? '') ?></p>
            <?php else: ?>
            <h4><a href="" class="stretched-link">Harga Terjangkau</a></h4>
            <p>Kami menawarkan harga yang kompetitif tanpa mengurangi kualitas produk.</p>
            <?php endif; ?>
          </div><!-- Icon-Box -->

          <!-- Feature 4 -->
          <div class="col-md-6 icon-box position-relative">
            <i class="bi bi-emoji-smile"></i>
            <?php if(!empty($aboutData['feature4_title'])): ?>
            <h4><a href="" class="stretched-link"><?= esc($aboutData['feature4_title']) ?></a></h4>
            <p><?= esc($aboutData['feature4_desc'] ?? '') ?></p>
            <?php else: ?>
            <h4><a href="" class="stretched-link">Pelayanan Ramah</a></h4>
            <p>Kepuasan pelanggan adalah prioritas kami dengan pelayanan yang cepat dan ramah.</p>
            <?php endif; ?>
          </div><!-- Icon-Box -->

        </div>
      </div>

    </div>

  </div>

</section><!-- /About Section -->

   

<!-- Services Section -->
<section id="services" class="services section">

  <?php
  // Ambil data services dari controller
  $servicesData = isset($services) ? $services : [];
  
  // Jika tidak ada data, gunakan default
  if(empty($servicesData)) {
      $servicesData = [
          'section_title' => 'Layanan Kami',
          'section_subtitle' => 'Kemudahan dan kenyamanan berbelanja fashion di ARS STORE',
          'service1_title' => 'Penjualan Pakaian',
          'service1_icon' => 'bi bi-bag',
          'service1_description' => 'Menyediakan berbagai pilihan pakaian pria dan wanita dengan model terbaru dan kualitas terbaik.',
          'service2_title' => 'Pengiriman Cepat',
          'service2_icon' => 'bi bi-truck',
          'service2_description' => 'Melayani pengiriman ke berbagai daerah dengan proses cepat dan aman sampai tujuan.',
          'service3_title' => 'Tukar & Retur',
          'service3_icon' => 'bi bi-arrow-repeat',
          'service3_description' => 'Kemudahan penukaran atau retur produk sesuai syarat demi kepuasan pelanggan.',
          'service4_title' => 'Customer Support',
          'service4_icon' => 'bi bi-headset',
          'service4_description' => 'Tim kami siap membantu pertanyaan dan kebutuhan Anda dengan pelayanan ramah dan responsif.'
      ];
  }
  ?>

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2><?= esc($servicesData['section_title'] ?? 'Layanan Kami') ?></h2>
    <p><?= esc($servicesData['section_subtitle'] ?? 'Kemudahan dan kenyamanan berbelanja fashion di ARS STORE') ?></p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <!-- Service 1 -->
      <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="service-item position-relative">
          <i class="<?= esc($servicesData['service1_icon'] ?? 'bi bi-bag') ?>"></i>
          <h4><a href="" class="stretched-link"><?= esc($servicesData['service1_title'] ?? 'Penjualan Pakaian') ?></a></h4>
          <p><?= esc($servicesData['service1_description'] ?? 'Menyediakan berbagai pilihan pakaian pria dan wanita dengan model terbaru dan kualitas terbaik.') ?></p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 2 -->
      <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="service-item position-relative">
          <i class="<?= esc($servicesData['service2_icon'] ?? 'bi bi-truck') ?>"></i>
          <h4><a href="" class="stretched-link"><?= esc($servicesData['service2_title'] ?? 'Pengiriman Cepat') ?></a></h4>
          <p><?= esc($servicesData['service2_description'] ?? 'Melayani pengiriman ke berbagai daerah dengan proses cepat dan aman sampai tujuan.') ?></p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 3 -->
      <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="service-item position-relative">
          <i class="<?= esc($servicesData['service3_icon'] ?? 'bi bi-arrow-repeat') ?>"></i>
          <h4><a href="" class="stretched-link"><?= esc($servicesData['service3_title'] ?? 'Tukar & Retur') ?></a></h4>
          <p><?= esc($servicesData['service3_description'] ?? 'Kemudahan penukaran atau retur produk sesuai syarat demi kepuasan pelanggan.') ?></p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 4 -->
      <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
        <div class="service-item position-relative">
          <i class="<?= esc($servicesData['service4_icon'] ?? 'bi bi-headset') ?>"></i>
          <h4><a href="" class="stretched-link"><?= esc($servicesData['service4_title'] ?? 'Customer Support') ?></a></h4>
          <p><?= esc($servicesData['service4_description'] ?? 'Tim kami siap membantu pertanyaan dan kebutuhan Anda dengan pelayanan ramah dan responsif.') ?></p>
        </div>
      </div><!-- End Service Item -->

    </div>
  </div>

</section><!-- /Services Section -->


  


   <!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

  <?php
  // Ambil data portfolio dari controller
  $portfolioData = isset($portfolio) ? $portfolio : [];
  $portfolioItems = isset($portfolio_items) ? $portfolio_items : [];
  
  // Jika tidak ada data, gunakan default
  if(empty($portfolioData)) {
      $portfolioData = [
          'section_title' => 'Portfolio',
          'section_subtitle' => 'Koleksi produk fashion terbaik dari ARS STORE',
          'filter_all' => 'All',
          'filter_1_label' => 'Muslimah',
          'filter_1_value' => 'filter-app',
          'filter_2_label' => 'Muslim',
          'filter_2_value' => 'filter-product',
          'filter_3_label' => 'Hijab',
          'filter_3_value' => 'filter-branding',
          'filter_4_label' => 'Anak-anak',
          'filter_4_value' => 'filter-books'
      ];
  }
  ?>

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2><?= esc($portfolioData['section_title'] ?? 'Portfolio') ?></h2>
    <p><?= esc($portfolioData['section_subtitle'] ?? 'Koleksi produk fashion terbaik dari ARS STORE') ?></p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      <!-- Portfolio Filters -->
      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter="*" class="filter-active"><?= esc($portfolioData['filter_all'] ?? 'All') ?></li>
        <li data-filter="<?= esc($portfolioData['filter_1_value'] ?? '.filter-app') ?>">
          <?= esc($portfolioData['filter_1_label'] ?? 'Muslimah') ?>
        </li>
        <li data-filter="<?= esc($portfolioData['filter_2_value'] ?? '.filter-product') ?>">
          <?= esc($portfolioData['filter_2_label'] ?? 'Muslim') ?>
        </li>
        <li data-filter="<?= esc($portfolioData['filter_3_value'] ?? '.filter-branding') ?>">
          <?= esc($portfolioData['filter_3_label'] ?? 'Hijab') ?>
        </li>
        <li data-filter="<?= esc($portfolioData['filter_4_value'] ?? '.filter-books') ?>">
          <?= esc($portfolioData['filter_4_label'] ?? 'Anak-anak') ?>
        </li>
      </ul><!-- End Portfolio Filters -->

      <!-- Portfolio Items -->
      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
        <?php if(!empty($portfolioItems)): ?>
          <?php foreach($portfolioItems as $item): ?>
            <?php if($item['is_active']): ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= esc($item['category']) ?>">
              <div class="portfolio-content h-100">
                <img src="<?= base_url('assets/img/portfolio/' . esc($item['image'])) ?>" class="img-fluid" alt="<?= esc($item['title']) ?>">
                <div class="portfolio-info">
                  <h4><?= esc($item['title']) ?></h4>
                  <p><?= esc($item['description']) ?></p>
                  <a href="<?= base_url('assets/img/portfolio/' . esc($item['image'])) ?>" 
                     title="<?= esc($item['title']) ?>" 
                     data-gallery="portfolio-gallery-<?= str_replace('filter-', '', $item['category']) ?>" 
                     class="glightbox preview-link">
                    <i class="bi bi-zoom-in"></i>
                  </a>
                  <a href="portfolio-details.html" title="More Details" class="details-link">
                    <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <?php endif; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Default items jika tidak ada data -->
          <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada portfolio yang ditampilkan</p>
          </div>
        <?php endif; ?>
      </div><!-- End Portfolio Container -->

    </div>
  </div>

</section><!-- /Portfolio Section -->

<!-- Contact Section -->
<section id="contact" class="contact section">

  <?php
  // Ambil data contact dari controller
  $contactData = isset($contact) ? $contact : [];
  
  // Jika tidak ada data, gunakan default
  if(empty($contactData)) {
      $contactData = [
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
  }
  ?>

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2><?= esc($contactData['section_title'] ?? 'Hubungi Kami') ?></h2>
    <p><?= esc($contactData['section_subtitle'] ?? 'Silakan hubungi ARS STORE untuk pertanyaan, pemesanan, atau kerja sama') ?></p>
  </div><!-- End Section Title -->

  <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <div class="col-lg-5">
        <!-- Address Info -->
        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
          <i class="<?= esc($contactData['address_icon'] ?? 'bi bi-geo-alt') ?> flex-shrink-0"></i>
          <div>
            <h3><?= esc($contactData['address_title'] ?? 'Alamat Toko') ?></h3>
            <p><?= nl2br(esc($contactData['address_content'] ?? 'ARS STORE – Jl. Raya Fashion No. 12, Kota Anda')) ?></p>
          </div>
        </div><!-- End Info Item -->

        <!-- Phone Info -->
        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
          <i class="<?= esc($contactData['phone_icon'] ?? 'bi bi-telephone') ?> flex-shrink-0"></i>
          <div>
            <h3><?= esc($contactData['phone_title'] ?? 'WhatsApp / Telepon') ?></h3>
            <p><?= esc($contactData['phone_content'] ?? '+62 812-3456-7890') ?></p>
          </div>
        </div><!-- End Info Item -->

        <!-- Email Info -->
        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
          <i class="<?= esc($contactData['email_icon'] ?? 'bi bi-envelope') ?> flex-shrink-0"></i>
          <div>
            <h3><?= esc($contactData['email_title'] ?? 'Email') ?></h3>
            <p><?= esc($contactData['email_content'] ?? 'arsstore@gmail.com') ?></p>
          </div>
        </div><!-- End Info Item -->

      </div>

      <!-- Contact Form -->
      <div class="col-lg-7">
        <form id="contactForm" class="php-email-form" data-aos="fade-up" data-aos-delay="500">
          <div class="row gy-4">
            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
            </div>

            <div class="col-md-6">
              <input type="email" class="form-control" name="email" placeholder="Email Aktif" required>
            </div>

            <div class="col-md-12">
              <input type="text" class="form-control" name="subject" placeholder="Subjek Pesan" required>
            </div>

            <div class="col-md-12">
              <textarea class="form-control" name="message" rows="6" placeholder="Tulis pesan Anda di sini..." required></textarea>
            </div>

            <div class="col-md-12 text-center">
              <div class="loading" style="display: none;">Mengirim...</div>
              <div class="error-message alert alert-danger" style="display: none;"></div>
              <div class="sent-message alert alert-success" style="display: none;">
                Pesan Anda berhasil dikirim. Terima kasih telah menghubungi ARS STORE!
              </div>

              <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </div>
          </div>
        </form>
      </div><!-- End Contact Form -->

    </div>
  </div>

</section><!-- /Contact Section -->

<!-- Add JavaScript for AJAX form submission -->
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const loadingDiv = form.querySelector('.loading');
    const errorDiv = form.querySelector('.error-message');
    const successDiv = form.querySelector('.sent-message');
    
    // Reset messages
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    errorDiv.innerHTML = '';
    
    // Show loading
    submitBtn.disabled = true;
    loadingDiv.style.display = 'block';
    
    // Collect form data
    const formData = new FormData(form);
    
    // Send AJAX request
    fetch('<?= site_url("website/contact/submit") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Success
            successDiv.style.display = 'block';
            form.reset();
        } else {
            // Error
            errorDiv.style.display = 'block';
            if (data.errors) {
                let errorMessages = '';
                for (const field in data.errors) {
                    errorMessages += data.errors[field] + '<br>';
                }
                errorDiv.innerHTML = errorMessages;
            } else {
                errorDiv.innerHTML = data.message || 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
    })
    .catch(error => {
        errorDiv.style.display = 'block';
        errorDiv.innerHTML = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
    })
    .finally(() => {
        loadingDiv.style.display = 'none';
        submitBtn.disabled = false;
    });
});
</script>  

  </main>

  <footer id="footer" class="footer">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">ars_store</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?=base_url('assets');?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?=base_url('assets');?>/vendor/php-email-form/validate.js"></script>
  <script src="<?=base_url('assets');?>/vendor/aos/aos.js"></script>
  <script src="<?=base_url('assets');?>/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?=base_url('assets');?>/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?=base_url('assets');?>/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?=base_url('assets');?>/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="<?=base_url('assets');?>/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="<?=base_url('assets');?>/js/main.js"></script>

</body>

</html>