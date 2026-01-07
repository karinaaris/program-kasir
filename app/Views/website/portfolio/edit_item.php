<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Edit Item Portfolio</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-edit me-2"></i> Edit Item Portfolio
                </h2>
                <div>
                    <a href="<?= site_url('website/portfolio') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- FLASH MESSAGE -->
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
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="<?= site_url('website/portfolio/update/' . $item['id']) ?>" 
      method="post" 
      enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Judul Item <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" 
                                    value="<?= esc($item['title']) ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach($categories as $value => $label): ?>
                                        <option value="<?= $value ?>" 
                                            <?= ($item['category'] == $value) ? 'selected' : '' ?>>
                                            <?= $label ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Current Image -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gambar Saat Ini</label>
                                <div class="mb-2">
                                    <?php if($item['image']): ?>
                                        <img src="<?= base_url('assets/img/portfolio/' . $item['image']) ?>" 
                                             alt="<?= esc($item['title']) ?>" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; height: auto;">
                                        <div class="mt-2">
                                            <small class="text-muted"><?= $item['image'] ?></small>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Belum ada gambar
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- New Image Upload -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gambar Baru (Opsional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <div class="form-text">
                                    Kosongkan jika tidak ingin mengubah gambar.
                                    <br>Ukuran maksimal 2MB. Format: JPG, JPEG, PNG
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3"><?= esc($item['description']) ?></textarea>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Urutan Tampil</label>
                                <input type="number" name="sort_order" class="form-control" 
                                    value="<?= $item['sort_order'] ?>">
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" 
                                        value="1" id="isActive" <?= $item['is_active'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="isActive">
                                        Aktif
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Info</label>
                                <div class="card border-light bg-light">
                                    <div class="card-body p-3">
                                        <small>
                                            <i class="fas fa-info-circle text-primary me-1"></i>
                                            <strong>ID:</strong> <?= $item['id'] ?><br>
                                            <strong>Dibuat:</strong> <?= date('d-m-Y H:i', strtotime($item['created_at'])) ?><br>
                                            <strong>Diupdate:</strong> <?= date('d-m-Y H:i', strtotime($item['updated_at'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Item
                            </button>
                            <a href="<?= site_url('website/portfolio') ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                    
                    <!-- DELETE FORM -->
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                <i class="fas fa-exclamation-triangle text-danger me-1"></i>
                                Hati-hati dengan aksi penghapusan
                            </small>
                        </div>
                        <div>
                            <form action="<?= site_url('website/portfolio/delete/' . $item['id']) ?>" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirmDelete()">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-1"></i> Hapus Item
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function confirmDelete() {
    return confirm('Apakah Anda yakin ingin menghapus item ini?\n\nTindakan ini tidak dapat dibatalkan!');
}
</script>

<?= $this->endSection() ?>