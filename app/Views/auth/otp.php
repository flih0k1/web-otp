<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body p-5">
                    <!-- Logo UAI -->
                    <div class="text-center mb-4">
                        <img src="<?php

                                    

                                    echo base_url('assets/img/logo.png'); ?>"
                            alt="Logo UAI" style="height: 80px;">
                        <h4 class="mt-3 text-primary">Verifikasi OTP</h4>
                        <p class="text-muted">Masukkan kode yang dikirim ke email Anda</p>
                    </div>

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

                    <!-- OTP Form -->
                    <form action="<?= base_url('auth/otp') ?>" method="POST">
                        <div class="mb-4">
                            <label for="otp_code" class="form-label">
                                <i class="fas fa-key me-2"></i>Kode OTP (6 digit)
                            </label>
                            <input type="text" class="form-control text-center" id="otp_code" name="otp_code"
                                placeholder="000000" maxlength="6" pattern="[0-9]{6}"
                                style="font-size: 24px; letter-spacing: 5px;" required>
                        </div>

                        <!-- Countdown Timer -->
                        <?php
                        use App\Models\OtpModel;
                        $session = \Config\Services::session();
                        $tempUserId = $session->get('temp_user_id');
                        $model = new OtpModel();
                        $otp = $model->getActiveOTP($tempUserId);
                        ?>
                        <div class="text-center mb-3">
                            <div class="alert alert-info" id="countdown-alert">
                                <i class="fas fa-clock me-2"></i>
                                Kode berlaku: <span id="countdown" class="fw-bold">05:00</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check me-2"></i>Verifikasi OTP
                            </button>
                        </div>
                    </form>

                    <!-- Resend OTP -->
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-link text-decoration-none" id="resendBtn" onclick="resendOTP()">
                            <i class="fas fa-redo me-1"></i>Kirim Ulang OTP
                        </button>
                    </div>

                    <!-- Back to Login -->
                    <div class="text-center mt-2">
                        <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Login
                        </a>
                    </div>

                    <!-- Attempts Info -->
                    <?php
                    $attempts = session()->get('otp_attempts') ?? 0;
                    $remaining = 3 - $attempts;
                    ?>
                    <?php if ($attempts > 0): ?>
                        <div class="text-center mt-3">
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Sisa percobaan: <?= $remaining ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var time = '<?php echo $otp['expires_at'] ?>'
    var targetTime = new Date(time).getTime();

    var countdownElement = document.getElementById('countdown');
    var resendBtn = document.getElementById('resendBtn');
    let countdownInterval;

    function updateCountdown() {
        var now = new Date().getTime();
        let timeLeft = Math.floor((targetTime - now) / 1000); // detik

        if (timeLeft <= 0) {
            countdownElement.textContent = '00:00';
            var alertElement = countdownElement.parentElement;
            alertElement.classList.remove('alert-info', 'alert-warning');
            alertElement.classList.add('alert-danger');
            alertElement.innerHTML =
                '<i class="fas fa-times-circle me-2"></i>Kode OTP telah kadaluarsa!';

            resendBtn.disabled = false;
            resendBtn.className = 'btn btn-warning text-decoration-none';

            // Redirect ke login setelah 3 detik
            setTimeout(() => {
                window.location.href = '<?= base_url('auth/login') ?>';
            }, 3000);

            return;
        }

        var minutes = Math.floor(timeLeft / 60);
        var seconds = timeLeft % 60;

        countdownElement.textContent =
            `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        // Warning saat 1 menit terakhir
        if (timeLeft <= 60) {
            var alertElement = countdownElement.parentElement;
            alertElement.classList.remove('alert-info');
            alertElement.classList.add('alert-warning');
        }
    }

    // Jalankan countdown tiap 1 detik
    // countdownInterval = setInterval(updateCountdown, 1000);
    updateCountdown(); // panggil sekali agar langsung tampil


    // Fungsi untuk kirim ulang OTP
    function resendOTP() {
        resendBtn.disabled = true;
        resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Mengirim...';

        fetch('<?= base_url('auth/resend-otp') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update target time baru
                    targetTime = new Date(data.expires_at).getTime();

                    // Reset tampilan countdown
                    var alertElement = countdownElement.parentElement;
                    alertElement.classList.remove('alert-danger', 'alert-warning');
                    alertElement.classList.add('alert-info');
                    alertElement.innerHTML = '<i class="fas fa-clock me-2"></i>Kode berlaku: <span id="countdown" class="fw-bold">05:00</span>';
                    
                    // Update reference countdown element
                    var newCountdownElement = document.getElementById('countdown');
                    if (newCountdownElement) {
                        countdownElement = newCountdownElement;
                    }

                    // Restart countdown
                    clearInterval(countdownInterval);
                    countdownInterval = setInterval(updateCountdown, 1000);
                    updateCountdown();

                    // Reset button
                    resendBtn.disabled = true;
                    resendBtn.className = 'btn btn-link text-decoration-none';
                    resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Kirim Ulang OTP';

                    // Show success message
                    showAlert('success', data.message);
                } else {
                    // Reset button on error
                    resendBtn.disabled = false;
                    resendBtn.className = 'btn btn-warning text-decoration-none';
                    resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Kirim Ulang OTP';
                    showAlert('danger', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resendBtn.disabled = false;
                resendBtn.className = 'btn btn-warning text-decoration-none';
                resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Kirim Ulang OTP';
                showAlert('danger', 'Gagal mengirim OTP. Silakan coba lagi.');
            });
    }

    // Fungsi untuk menampilkan alert
    function showAlert(type, message) {
        var alertContainer = document.querySelector('.card-body');
        var existingAlert = alertContainer.querySelector('.alert:not(#countdown-alert)');

        if (existingAlert) {
            existingAlert.remove();
        }

        var alertHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

        var logoDiv = alertContainer.querySelector('.text-center');
        logoDiv.insertAdjacentHTML('afterend', alertHTML);
    }

    // Jalankan countdown setiap detik
    countdownInterval = setInterval(updateCountdown, 1000);

    // Auto focus ke input OTP
    document.getElementById('otp_code').focus();

    // Format input OTP (hanya angka)
    document.getElementById('otp_code').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
<?= $this->endSection() ?>