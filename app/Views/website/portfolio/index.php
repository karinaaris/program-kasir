<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Portfolio Section</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-images me-2"></i> Portfolio Section
                </h2>
                <div>
                    <a href="<?= site_url('website/portfolio/create') ?>" class="btn btn-success me-2">
                        <i class="fas fa-plus me-1"></i>Tambah Item
                    </a>
                    <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- FLASH MESSAGE -->
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- SECTION SETTINGS -->
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-cog me-2"></i>Pengaturan Section</span>
                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#settingsCollapse">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="collapse show" id="settingsCollapse">
                    <div class="card-body">
                        <form action="<?= site_url('website/portfolio/update-section') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= isset($portfolio['id']) ? $portfolio['id'] : '' ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Judul Section <span class="text-danger">*</span></label>
                                    <input type="text" name="section_title" class="form-control" 
                                        value="<?= isset($portfolio['section_title']) ? esc($portfolio['section_title']) : 'Portfolio' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sub Judul <span class="text-danger">*</span></label>
                                    <input type="text" name="section_subtitle" class="form-control" 
                                        value="<?= isset($portfolio['section_subtitle']) ? esc($portfolio['section_subtitle']) : 'Koleksi produk fashion terbaik' ?>" required>
                                </div>
                            </div>

                            <h6 class="mt-4 mb-3">Filter Categories</h6>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Label "All"</label>
                                    <input type="text" name="filter_all" class="form-control" 
                                        value="<?= isset($portfolio['filter_all']) ? esc($portfolio['filter_all']) : 'All' ?>">
                                </div>
                                <?php for ($i = 1; $i <= 4; $i++) : ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-light">
                                            <div class="card-body p-3">
                                                <h6 class="card-title">Filter <?= $i ?></h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Label</label>
                                                        <input type="text" name="filter_<?= $i ?>_label" class="form-control" 
                                                            value="<?= isset($portfolio['filter_' . $i . '_label']) ? esc($portfolio['filter_' . $i . '_label']) : '' ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Value (Class)</label>
                                                        <input type="text" name="filter_<?= $i ?>_value" class="form-control" 
                                                            value="<?= isset($portfolio['filter_' . $i . '_value']) ? esc($portfolio['filter_' . $i . '_value']) : '' ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ITEMS LIST -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-list me-2"></i>Daftar Item Portfolio
                </div>
                <div class="card-body p-0">
                    <?php if(!empty($items)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Gambar</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Urutan</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach($items as $item): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <img src="<?= base_url('assets/img/portfolio/' . $item['image']) ?>" 
                                                     alt="<?= esc($item['title']) ?>" 
                                                     class="img-thumbnail" 
                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                            </td>
                                            <td><?= esc($item['title']) ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= $item['category'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($item['is_active']): ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $item['sort_order'] ?></td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?= site_url('website/portfolio/edit/' . $item['id']) ?>" 
                                                       class="btn btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <a href="<?= site_url('website/portfolio/toggle-status/' . $item['id']) ?>" 
                                                       class="btn <?= $item['is_active'] ? 'btn-secondary' : 'btn-success' ?>" 
                                                       title="<?= $item['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                        <i class="fas <?= $item['is_active'] ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                                                    </a>
                                                    
                                                    <form action="<?= site_url('website/portfolio/delete/' . $item['id']) ?>" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <button type="submit" class="btn btn-danger" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-images fa-4x text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum ada item portfolio</h4>
                            <p class="text-muted mb-4">Silakan tambahkan item portfolio terlebih dahulu</p>
                            <a href="<?= site_url('website/portfolio/create') ?>" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i>Tambah Item
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>