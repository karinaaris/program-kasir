<li class="nav-item active">
                <a class="nav-link" href="<?= site_url('dashboard') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MENU
            </div>







            <!-- MENU WAKTU UTS 
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Barang</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Components:</h6>
                        <a class="collapse-item" href="<?= site_url('transaksi/index') ?>">Data Barang</a>
                       
                    </div>
                </div>
            </li> -->












            <!-- MENU DATA BARANG -->
            <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBarang"
                    aria-expanded="true" aria-controls="collapseBarang">
                    <i class="fas fa-fw fa-box"></i>
                    <span>Barang</span>
                </a>
                <div id="collapseBarang" class="collapse" aria-labelledby="headingBarang"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">DATA BARANG:</h6>
                        <a class="collapse-item" href="<?= site_url('barang/index') ?>">Stok Barang</a>
                    </div>
                </div>
            </li>

              <!-- MENU PEMBELIAN-->
            <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                    aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-fw fa-truck"></i>
                    <span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" aria-labelledby="headingPembelian"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">PEMBELIAN :</h6>
                        <a class="collapse-item" href="<?= site_url('pembelian/index') ?>">Data Pembelian</a>
                    </div>
                </div>
            </li>

                <!-- MENU SUPPLIER-->
            <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSupplier"
                    aria-expanded="true" aria-controls="collapseSupplier">
                    <i class="fas fa-truck-loading"></i>
                    <span>Supplier</span>
                </a>
                <div id="collapseSupplier" class="collapse" aria-labelledby="headingLaporan"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Supplier :</h6>
                        <a class="collapse-item" href="<?= site_url('supplier/index') ?>">Data Supplier</a>
                    </div>
                </div>
            </li>


            <!-- MENU PENJUALAN-->
            <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                    aria-expanded="true" aria-controls="collapsePejualan">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" aria-labelledby="headingPenjualan"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">PENJUALAN :</h6>
                        <a class="collapse-item" href="<?= site_url('penjualan/index') ?>">Data Penjualan</a>
                    </div>
                </div>
            </li>


              <!-- MENU PENJUALAN-->
            <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                    aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
                <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">LAPORAN :</h6>
                        <a class="collapse-item" href="<?= site_url('kas/index') ?>">Laporan Arus Kas</a>
                        <a class="collapse-item" href="<?= site_url('laporan/laba-rugi') ?>">Laporan Laba Rugi</a>
       
                    </div>
                </div>
            </li>
            

                    <!-- MENU WEBSITE ARS STORE -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseWebsite"
        aria-expanded="true" aria-controls="collapseWebsite">
        <i class="fas fa-fw fa-store"></i>
        <span>Website ARS STORE</span>
    </a>
    <div id="collapseWebsite" class="collapse" aria-labelledby="headingWebsite"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">KONTEN WEBSITE:</h6>
            <a class="collapse-item" href="<?= site_url('website/home') ?>">Home</a>
            <a class="collapse-item" href="<?= site_url('website/about') ?>">About Section</a>
            <a class="collapse-item" href="<?= site_url('website/services') ?>">Layanan</a>
            <a class="collapse-item" href="<?= site_url('website/portfolio') ?>">Produk/Portfolio</a>
            <a class="collapse-item" href="<?= site_url('website/contact') ?>">Kontak</a>
        </div>
    </div>
</li>




