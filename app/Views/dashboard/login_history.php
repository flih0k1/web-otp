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
                        <h3 class="mb-0">Riwayat Login</h3>
                        <small>Simple Note App - UAI</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-light">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Aktivitas Login Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($history)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada riwayat login</h6>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu Login</th>
                                        <th>Status</th>
                                        <th>IP Address</th>
                                        <th>User Agent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $log): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-clock me-2 text-muted"></i>
                                                <?= date('d/m/Y H:i:s', strtotime($log['waktu_login'])) ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                $statusIcon = '';
                                                
                                                switch ($log['status_login']) {
                                                    case 'Sukses':
                                                        $statusClass = 'success';
                                                        $statusIcon = 'check-circle';
                                                        break;
                                                    case 'Gagal Password':
                                                        $statusClass = 'danger';
                                                        $statusIcon = 'times-circle';
                                                        break;
                                                    case 'Gagal OTP':
                                                        $statusClass = 'warning';
                                                        $statusIcon = 'exclamation-triangle';
                                                        break;
                                                    case 'Timeout':
                                                        $statusClass = 'secondary';
                                                        $statusIcon = 'clock';
                                                        break;
                                                    case 'Rate Limited':
                                                        $statusClass = 'dark';
                                                        $statusIcon = 'ban';
                                                        break;
                                                    default:
                                                        $statusClass = 'secondary';
                                                        $statusIcon = 'question-circle';
                                                }
                                                ?>
                                                <span class="badge bg-<?= $statusClass ?>">
                                                    <i class="fas fa-<?= $statusIcon ?> me-1"></i>
                                                    <?= $log['status_login'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <code><?= esc($log['ip_address']) ?></code>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= character_limiter(esc($log['user_agent']), 50) ?>
                                                </small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Security Info -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6 class="text-primary mb-2">
                                <i class="fas fa-shield-alt me-2"></i>Informasi Keamanan
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Status Login:</strong><br>
                                        • <span class="badge bg-success">Sukses</span> - Login berhasil<br>
                                        • <span class="badge bg-danger">Gagal Password</span> - Password salah<br>
                                        • <span class="badge bg-warning">Gagal OTP</span> - Kode OTP salah
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Keamanan:</strong><br>
                                        • <span class="badge bg-secondary">Timeout</span> - OTP kadaluarsa<br>
                                        • <span class="badge bg-dark">Rate Limited</span> - Terlalu banyak percobaan<br>
                                        • Periksa aktivitas yang mencurigakan
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>