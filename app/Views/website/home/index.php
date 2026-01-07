<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Home/Hero Section</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-home me-2"></i> Home/Hero Section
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
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-edit me-2"></i>Edit Hero Content
                        </div>
                        <div class="card-body">
                            <form action="<?= site_url('website/home/update') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= isset($hero['id']) ? $hero['id'] : '' ?>">

                                <div class="mb-3">
                                    <label class="form-label">Judul Hero <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" 
                                        value="<?= isset($hero['title']) ? esc($hero['title']) : 'Tampil Stylish Bersama ARS STORE' ?>" required>
                                    <small class="text-muted">Judul utama yang akan ditampilkan di hero section</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="4" required><?= isset($hero['description']) ? esc($hero['description']) : 'Temukan koleksi pakaian trendy, nyaman, dan berkualitas untuk menunjang gaya harian Anda. ARS STORE – pilihan tepat untuk tampil percaya diri setiap saat.' ?></textarea>
                                    <small class="text-muted">Deskripsi singkat di bawah judul</small>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Tombol 1 - Text <span class="text-danger">*</span></label>
                                        <input type="text" name="button1_text" class="form-control" 
                                            value="<?= isset($hero['button1_text']) ? esc($hero['button1_text']) : 'Get Started' ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tombol 1 - Link <span class="text-danger">*</span></label>
                                        <input type="text" name="button1_link" class="form-control" 
                                            value="<?= isset($hero['button1_link']) ? esc($hero['button1_link']) : '#about' ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Tombol 2 - Text <span class="text-danger">*</span></label>
                                        <input type="text" name="button2_text" class="form-control" 
                                            value="<?= isset($hero['button2_text']) ? esc($hero['button2_text']) : 'Watch Video' ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tombol 2 - Link <span class="text-danger">*</span></label>
                                        <input type="text" name="button2_link" class="form-control" 
                                            value="<?= isset($hero['button2_link']) ? esc($hero['button2_link']) : 'https://www.youtube.com/watch?v=Y7f98aduVJ8' ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" 
                                            value="1" id="isActive" <?= (isset($hero['is_active']) && $hero['is_active'] == 1) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="isActive">
                                            Aktifkan Hero Section
                                        </label>
                                    </div>
                                    <small class="text-muted">Jika tidak dicentang, hero section tidak akan ditampilkan di halaman depan</small>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- IMAGE UPLOAD -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-image me-2"></i>Hero Image
                        </div>
                        <div class="card-body text-center">
                            <?php if(isset($hero['image'])): ?>
                                <div class="mb-3">
                                    <img src="<?= base_url('assets/img/' . $hero['image']) ?>" 
                                         alt="Hero Image" 
                                         class="img-fluid rounded shadow-sm" 
                                         style="max-height: 200px;">
                                    <div class="mt-2">
                                        <small class="text-muted"><?= $hero['image'] ?></small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <form action="<?= site_url('website/home/update') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= isset($hero['id']) ? $hero['id'] : '' ?>">
                                <input type="hidden" name="title" value="<?= isset($hero['title']) ? esc($hero['title']) : '' ?>">
                                <input type="hidden" name="description" value="<?= isset($hero['description']) ? esc($hero['description']) : '' ?>">
                                <input type="hidden" name="button1_text" value="<?= isset($hero['button1_text']) ? esc($hero['button1_text']) : '' ?>">
                                <input type="hidden" name="button1_link" value="<?= isset($hero['button1_link']) ? esc($hero['button1_link']) : '' ?>">
                                <input type="hidden" name="button2_text" value="<?= isset($hero['button2_text']) ? esc($hero['button2_text']) : '' ?>">
                                <input type="hidden" name="button2_link" value="<?= isset($hero['button2_link']) ? esc($hero['button2_link']) : '' ?>">
                                <input type="hidden" name="is_active" value="<?= isset($hero['is_active']) ? $hero['is_active'] : 1 ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Upload Gambar Baru</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <div class="form-text">
                                        Ukuran maksimal 2MB. Format: JPG, JPEG, PNG<br>
                                        Rekomendasi: 800x600 px
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-upload me-1"></i> Update Gambar
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- PREVIEW -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-eye me-2"></i>Preview
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Tips:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Gunakan judul yang menarik perhatian</li>
                                    <li>Deskripsi singkat dan jelas</li>
                                    <li>Gambar harus menarik dan relevan</li>
                                    <li>Link tombol harus valid</li>
                                </ul>
                            </div>
                            
                            <?php if(isset($hero)): ?>
                            <div class="mt-3">
                                <h6>Data Saat Ini:</h6>
                                <small>
                                    <strong>Status:</strong> 
                                    <?= ($hero['is_active'] == 1) ? 
                                        '<span class="badge bg-success">Aktif</span>' : 
                                        '<span class="badge bg-secondary">Nonaktif</span>' ?>
                                    <br>
                                    <strong>Terakhir Update:</strong> 
                                    <?= isset($hero['updated_at']) ? date('d/m/Y H:i', strtotime($hero['updated_at'])) : '-' ?>
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>