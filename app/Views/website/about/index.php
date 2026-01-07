<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>About Section</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-info-circle me-2"></i> About Section
                </h2>
                <div>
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

            <?php if (isset($errors)) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error) : ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="close" data-bs-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="<?= site_url('website/about/update') ?>" method="post">
                <?= csrf_field() ?>
                
                <input type="hidden" name="id" value="<?= isset($about['id']) ? $about['id'] : '' ?>">

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-heading me-2"></i>Judul Section
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" name="section_title" class="form-control" 
                                value="<?= isset($about['section_title']) ? esc($about['section_title']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sub Judul</label>
                            <input type="text" name="section_subtitle" class="form-control" 
                                value="<?= isset($about['section_subtitle']) ? esc($about['section_subtitle']) : '' ?>">
                        </div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-file-alt me-2"></i>Konten Utama
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Headline <span class="text-danger">*</span></label>
                            <input type="text" name="headline" class="form-control" 
                                value="<?= isset($about['headline']) ? esc($about['headline']) : '' ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required><?= isset($about['description']) ? esc($about['description']) : '' ?></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Teks Tombol</label>
                            <input type="text" name="button_text" class="form-control" 
                                value="<?= isset($about['button_text']) ? esc($about['button_text']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Link Tombol</label>
                            <input type="text" name="button_link" class="form-control" 
                                value="<?= isset($about['button_link']) ? esc($about['button_link']) : '' ?>">
                        </div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-star me-2"></i>Fitur (Icon Section)
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php for ($i = 1; $i <= 4; $i++) : ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card border-light">
                                        <div class="card-body">
                                            <h6 class="card-title text-primary">
                                                <i class="fas fa-cog me-1"></i> Fitur <?= $i ?>
                                            </h6>
                                            <div class="form-group mb-3">
                                                <label class="form-label">Judul Fitur</label>
                                                <input type="text" name="feature<?= $i ?>_title" class="form-control" 
                                                    value="<?= isset($about['feature' . $i . '_title']) ? esc($about['feature' . $i . '_title']) : '' ?>">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Deskripsi</label>
                                                <input type="text" name="feature<?= $i ?>_desc" class="form-control" 
                                                    value="<?= isset($about['feature' . $i . '_desc']) ? esc($about['feature' . $i . '_desc']) : '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>