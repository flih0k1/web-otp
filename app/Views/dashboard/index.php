<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="uai-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center">
                    <img src="<?php echo base_url('assets/img/logo.png'); ?>"
                        alt="Logo UAI" style="height: 50px;">
                    <div>
                        <h3 class="mb-0">Simple Note App</h3>
                        <small>Universitas Al Azhar Indonesia</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i><?= $user['full_name'] ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('dashboard/login-history') ?>">
                                <i class="fas fa-history me-2"></i>Riwayat Login
                            </a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1">Selamat datang, <?= $user['full_name'] ?>!</h4>
                            <p class="text-muted mb-0">
                                Kelola catatan pribadi Anda dengan mudah dan aman.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="<?= base_url('dashboard/add-note') ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Catatan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Section -->
    <div class="row">
        <div class="col-12">
            <h5 class="mb-3">
                <i class="fas fa-sticky-note me-2 text-primary"></i>
                Catatan Saya (<?= count($notes) ?>)
            </h5>
        </div>
    </div>

    <?php if (empty($notes)): ?>
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-sticky-note fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada catatan</h5>
                        <p class="text-muted">Mulai buat catatan pertama Anda!</p>
                        <a href="<?= base_url('dashboard/add-note') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Catatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Notes Grid -->
        <div class="row">
            <?php foreach ($notes as $note): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card note-card h-100">
                        <div class="card-body">
                            <h6 class="card-title text-primary">
                                <?= esc($note['title']) ?>
                            </h6>
                            <p class="card-text text-muted small">
                                <?= character_limiter(esc($note['content']), 100) ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="row align-items-center">
                                <div class="col">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($note['updated_at'])) ?>
                                    </small>
                                </div>
                                <div class="col-auto">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('dashboard/edit-note/' . $note['id']) ?>"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('dashboard/delete-note/' . $note['id']) ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus catatan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>