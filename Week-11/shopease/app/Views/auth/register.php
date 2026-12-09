<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 480px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Buat Akun</h1>
            <p class="text-muted">Sudah punya akun? <a href="<?= url_to('login') ?>" class="text-brand">Masuk</a></p>
            <form action="<?= url_to('register') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input id="name" name="name" value="<?= esc(old('name')) ?>" class="form-control" autocomplete="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" minlength="8" required>
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>
                <div class="mb-3">
                    <label for="password_confirm" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control" autocomplete="new-password" required>
                </div>
                <button class="btn btn-brand w-100">Daftar</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
