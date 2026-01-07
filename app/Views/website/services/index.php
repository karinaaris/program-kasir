<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Services Section</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-concierge-bell me-2"></i> Services Section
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
            <form action="<?= site_url('website/services/update') ?>" method="post">
                <?= csrf_field() ?>
                
                <input type="hidden" name="id" value="<?= isset($services['id']) ? $services['id'] : '' ?>">

                <!-- Judul Section -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-heading me-2"></i>Judul Section
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Judul Section <span class="text-danger">*</span></label>
                            <input type="text" name="section_title" class="form-control" 
                                value="<?= isset($services['section_title']) ? esc($services['section_title']) : 'Layanan Kami' ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sub Judul <span class="text-danger">*</span></label>
                            <input type="text" name="section_subtitle" class="form-control" 
                                value="<?= isset($services['section_subtitle']) ? esc($services['section_subtitle']) : 'Kemudahan dan kenyamanan berbelanja fashion di ARS STORE' ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-cogs me-2"></i>Layanan Kami
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php for ($i = 1; $i <= 4; $i++) : ?>
                                <div class="col-md-6 mb-4">
                                    <div class="card border-light">
                                        <div class="card-body">
                                            <h5 class="card-title text-primary">
                                                <i class="fas fa-star me-1"></i> Layanan <?= $i ?>
                                            </h5>
                                            
                                            <div class="form-group mb-3">
                                                <label class="form-label">Judul Layanan <?= $i ?></label>
                                                <input type="text" name="service<?= $i ?>_title" class="form-control" 
                                                    value="<?= isset($services['service' . $i . '_title']) ? esc($services['service' . $i . '_title']) : '' ?>">
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label class="form-label">Icon (Class Bootstrap Icons)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="<?= isset($services['service' . $i . '_icon']) ? esc($services['service' . $i . '_icon']) : 'bi bi-bag' ?>"></i></span>
                                                    <input type="text" name="service<?= $i ?>_icon" class="form-control" 
                                                        value="<?= isset($services['service' . $i . '_icon']) ? esc($services['service' . $i . '_icon']) : '' ?>"
                                                        placeholder="Contoh: bi bi-bag, bi bi-truck">
                                                </div>
                                                <small class="text-muted">Gunakan class dari <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></small>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Deskripsi Layanan</label>
                                                <textarea name="service<?= $i ?>_description" class="form-control" rows="3"><?= isset($services['service' . $i . '_description']) ? esc($services['service' . $i . '_description']) : '' ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Tips:</strong> Gunakan icon dari Bootstrap Icons. Contoh: 
                            <code>bi bi-bag</code>, 
                            <code>bi bi-truck</code>, 
                            <code>bi bi-arrow-repeat</code>, 
                            <code>bi bi-headset</code>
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