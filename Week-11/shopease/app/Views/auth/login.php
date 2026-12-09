<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 440px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Masuk</h1>
            <p class="text-muted">Belum punya akun? <a href="<?= url_to('register') ?>" class="text-brand">Daftar di sini</a></p>
            <form action="<?= url_to('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" autocomplete="email" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                </div>
                <button class="btn btn-brand w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
