<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="uai-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center">
                     <img src="<?php echo base_url('assets/img/logo.png'); ?>"
                        alt="Logo UAI" style="height: 50px;">3">
                    <div>
                        <h3 class="mb-0">Tambah Catatan</h3>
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
    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-4">
                    <form action="<?= base_url('dashboard/save-note') ?>" method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-2"></i>Judul Catatan *
                            </label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="Masukkan judul catatan" required>
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Isi Catatan
                            </label>
                            <textarea class="form-control" id="content" name="content" rows="10" 
                                      placeholder="Tulis catatan Anda di sini..."></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Catatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Auto focus ke input title
document.getElementById('title').focus();

// Character counter untuk content
const contentTextarea = document.getElementById('content');
const maxLength = 5000;

// Buat element counter
const counterDiv = document.createElement('div');
counterDiv.className = 'text-muted small mt-1';
counterDiv.innerHTML = `<i class="fas fa-info-circle me-1"></i>0 / ${maxLength} karakter`;
contentTextarea.parentNode.appendChild(counterDiv);

contentTextarea.addEventListener('input', function() {
    const currentLength = this.value.length;
    counterDiv.innerHTML = `<i class="fas fa-info-circle me-1"></i>${currentLength} / ${maxLength} karakter`;
    
    if (currentLength > maxLength * 0.9) {
        counterDiv.className = 'text-warning small mt-1';
    } else {
        counterDiv.className = 'text-muted small mt-1';
    }
});
</script>
<?= $this->endSection() ?>