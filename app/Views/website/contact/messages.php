<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Contact Messages</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-inbox me-2"></i> Contact Messages
                </h2>
                <div>
                    <a href="<?= site_url('website/contact') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- MESSAGES TABLE -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-envelope me-2"></i>Daftar Pesan
                    <?php if($unreadCount > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $unreadCount ?> belum dibaca</span>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <?php if(!empty($messages)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Pengirim</th>
                                        <th>Subjek</th>
                                        <th>Pesan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th width="120" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($messages as $msg): ?>
                                        <tr class="<?= $msg['is_read'] ? '' : 'table-warning' ?>">
                                            <td><?= $msg['id'] ?></td>
                                            <td>
                                                <strong><?= esc($msg['name']) ?></strong><br>
                                                <small class="text-muted"><?= esc($msg['email']) ?></small>
                                            </td>
                                            <td><?= esc($msg['subject']) ?></td>
                                            <td>
                                                <small class="text-truncate d-block" style="max-width: 200px;">
                                                    <?= esc(substr($msg['message'], 0, 80)) ?>...
                                                </small>
                                            </td>
                                            <td>
                                                <small><?= date('d/m/Y', strtotime($msg['created_at'])) ?></small><br>
                                                <small class="text-muted"><?= date('H:i', strtotime($msg['created_at'])) ?></small>
                                            </td>
                                            <td>
                                                <?php if(!$msg['is_read']): ?>
                                                    <span class="badge bg-danger">Baru</span>
                                                <?php endif; ?>
                                                <?php if($msg['is_replied']): ?>
                                                    <span class="badge bg-success">Sudah dibalas</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Belum dibalas</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?= site_url('website/contact/message/' . $msg['id']) ?>" 
                                                       class="btn btn-info" title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    <?php if(!$msg['is_read']): ?>
                                                    <a href="<?= site_url('website/contact/mark-as-read/' . $msg['id']) ?>" 
                                                       class="btn btn-warning" title="Tandai Sudah Dibaca">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <form action="<?= site_url('website/contact/delete-message/' . $msg['id']) ?>" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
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
                        
                        <!-- PAGINATION -->
                        <?php if(isset($pager) && $pager->getPageCount() > 1): ?>
                        <div class="card-footer">
                            <nav aria-label="Page navigation">
                                <?= $pager->links() ?>
                            </nav>
                        </div>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-envelope-open fa-4x text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum ada pesan</h4>
                            <p class="text-muted mb-4">Belum ada pesan yang masuk dari pengunjung</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>