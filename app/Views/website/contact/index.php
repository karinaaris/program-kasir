<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Contact Section</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-address-book me-2"></i> Contact Section
                </h2>
                <div>
                    <a href="<?= site_url('website/contact/messages') ?>" class="btn btn-info me-2 position-relative">
                        <i class="fas fa-envelope me-1"></i> Pesan
                        <?php if($unreadCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $unreadCount ?>
                        </span>
                        <?php endif; ?>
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

            <!-- RECENT MESSAGES -->
            <?php if(!empty($recentMessages)): ?>
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-inbox me-2"></i>Pesan Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach($recentMessages as $msg): ?>
                        <a href="<?= site_url('website/contact/message/' . $msg['id']) ?>" 
                           class="list-group-item list-group-item-action <?= $msg['is_read'] ? '' : 'fw-bold' ?>">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?= esc($msg['name']) ?> <small class="text-muted"><?= esc($msg['email']) ?></small></h6>
                                <small><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></small>
                            </div>
                            <p class="mb-1"><?= esc($msg['subject']) ?></p>
                            <small class="text-truncate d-block"><?= esc(substr($msg['message'], 0, 100)) ?>...</small>
                            <div class="mt-1">
                                <?php if(!$msg['is_read']): ?>
                                    <span class="badge bg-danger">Baru</span>
                                <?php endif; ?>
                                <?php if($msg['is_replied']): ?>
                                    <span class="badge bg-success">Sudah dibalas</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Belum dibalas</span>
                                <?php endif; ?>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="<?= site_url('website/contact/messages') ?>" class="btn btn-sm btn-outline-info">
                        Lihat Semua Pesan <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- SECTION SETTINGS -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-cog me-2"></i>Pengaturan Contact Section</span>
                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#settingsCollapse">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="collapse show" id="settingsCollapse">
                    <div class="card-body">
                        <form action="<?= site_url('website/contact/update-section') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= isset($contact['id']) ? $contact['id'] : '' ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Judul Section <span class="text-danger">*</span></label>
                                    <input type="text" name="section_title" class="form-control" 
                                        value="<?= isset($contact['section_title']) ? esc($contact['section_title']) : 'Hubungi Kami' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sub Judul <span class="text-danger">*</span></label>
                                    <input type="text" name="section_subtitle" class="form-control" 
                                        value="<?= isset($contact['section_subtitle']) ? esc($contact['section_subtitle']) : 'Silakan hubungi ARS STORE untuk pertanyaan' ?>" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Address Info -->
                            <h5 class="mb-3"><i class="fas fa-map-marker-alt text-primary me-2"></i> Informasi Alamat</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="address_title" class="form-control" 
                                        value="<?= isset($contact['address_title']) ? esc($contact['address_title']) : 'Alamat Toko' ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Icon</label>
                                    <input type="text" name="address_icon" class="form-control" 
                                        value="<?= isset($contact['address_icon']) ? esc($contact['address_icon']) : 'bi bi-geo-alt' ?>"
                                        placeholder="Contoh: bi bi-geo-alt">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Isi Alamat</label>
                                    <textarea name="address_content" class="form-control" rows="2"><?= isset($contact['address_content']) ? esc($contact['address_content']) : '' ?></textarea>
                                </div>
                            </div>

                            <!-- Phone Info -->
                            <h5 class="mb-3"><i class="fas fa-phone text-primary me-2"></i> Informasi Telepon</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="phone_title" class="form-control" 
                                        value="<?= isset($contact['phone_title']) ? esc($contact['phone_title']) : 'WhatsApp / Telepon' ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Icon</label>
                                    <input type="text" name="phone_icon" class="form-control" 
                                        value="<?= isset($contact['phone_icon']) ? esc($contact['phone_icon']) : 'bi bi-telephone' ?>"
                                        placeholder="Contoh: bi bi-telephone">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" name="phone_content" class="form-control" 
                                        value="<?= isset($contact['phone_content']) ? esc($contact['phone_content']) : '+62 812-3456-7890' ?>">
                                </div>
                            </div>

                            <!-- Email Info -->
                            <h5 class="mb-3"><i class="fas fa-envelope text-primary me-2"></i> Informasi Email</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="email_title" class="form-control" 
                                        value="<?= isset($contact['email_title']) ? esc($contact['email_title']) : 'Email' ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Icon</label>
                                    <input type="text" name="email_icon" class="form-control" 
                                        value="<?= isset($contact['email_icon']) ? esc($contact['email_icon']) : 'bi bi-envelope' ?>"
                                        placeholder="Contoh: bi bi-envelope">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Alamat Email</label>
                                    <input type="email" name="email_content" class="form-control" 
                                        value="<?= isset($contact['email_content']) ? esc($contact['email_content']) : 'arsstore@gmail.com' ?>">
                                </div>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Tips:</strong> Gunakan icon dari Bootstrap Icons. Contoh: 
                                <code>bi bi-geo-alt</code>, 
                                <code>bi bi-telephone</code>, 
                                <code>bi bi-envelope</code>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>