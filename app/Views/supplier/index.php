<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Supplier</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-truck me-2"></i> Data Supplier
                </h2>
                <div>
                    <a href="<?= base_url('supplier/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i>Tambah Data
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <form method="GET" action="<?= base_url('supplier') ?>" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari kode supplier / nama supplier..."
                        value="<?= $_GET['search'] ?? '' ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

            <!-- FLASH MESSAGE -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- TABLE -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-info">
                            <tr>
                                <th style="color:black; font-weight:bold;" width="5%">No</th>
                                <th style="color:black; font-weight:bold;">Tanggal</th>
                                <th style="color:black; font-weight:bold;">Kode Supplier</th>
                                <th style="color:black; font-weight:bold;">Nama Supplier</th>
                                <th style="color:black; font-weight:bold;">Kategori</th>
                                <th style="color:black; font-weight:bold;">Nama Barang</th>
                                <th style="color:black; font-weight:bold;">Alamat</th>
                                <th style="color:black; font-weight:bold;">No HP</th>
                                <th style="color:black; font-weight:bold;" width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php if(!empty($supplier)): ?>
                                <?php foreach($supplier as $item): ?>
                                    <tr>
                                        <td style="color:black"><?= $no++ ?></td>
                                        <td style="color:black"><?= date('d/m/Y', strtotime($item['created_at'])) ?></td>
                                        <td style="color:blue"><?= $item['kode_supplier'] ?></td>
                                        <td style="color:black"><?= $item['nama_supplier'] ?></td>
                                        <td style="color:black">
                                            <?php 
                                                // Tampilkan kategori barang dari supplier ini
                                                if(isset($item['barang']) && !empty($item['barang'])):
                                                    $categories = array_unique(array_column($item['barang'], 'kategori'));
                                                    echo implode(', ', $categories);
                                                else:
                                                    echo '-';
                                                endif;
                                            ?>
                                        </td>
                                        <td style="color:black">
                                            <?php 
                                                // Tampilkan nama barang dari supplier ini
                                                if(isset($item['barang']) && !empty($item['barang'])):
                                                    $barangNames = array_column($item['barang'], 'nama_barang');
                                                    echo implode(', ', array_slice($barangNames, 0, 2));
                                                    if(count($barangNames) > 2):
                                                        echo '...';
                                                    endif;
                                                else:
                                                    echo '-';
                                                endif;
                                            ?>
                                        </td>

          
                                        
      
                                        <td style="color:black"><?= $item['alamat'] ?? '-' ?></td>
                                        <td style="color:black"><?= $item['telepon'] ?? '-' ?></td>
                                        
                                        <td class="text-center">
                                            <a href="<?= base_url('supplier/detail/' . $item['id_supplier']) ?>" 
                                                class="btn btn-info btn-sm mb-1" 
                                                title="Detail Supplier">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <a href="<?= base_url('supplier/edit/' . $item['id_supplier']) ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?= base_url('supplier/delete/' . $item['id_supplier']) ?>" method="POST" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-truck fa-2x mb-3 d-block"></i>
                                        Tidak ada data supplier
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>