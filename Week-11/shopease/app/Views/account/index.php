<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 720px">
    <h1 class="fw-bold mb-4">Akun Saya</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <i class="bi bi-person-circle display-5 text-brand"></i>
                <div>
                    <h2 class="h4 mb-0"><?= esc($user['name']) ?></h2>
                    <span class="text-muted"><?= esc($user['email']) ?></span>
                </div>
                <span class="badge text-bg-<?= $user['role'] === 'admin' ? 'dark' : 'light' ?> ms-auto text-uppercase"><?= esc($user['role']) ?></span>
            </div>
            <dl class="row mb-0">
                <dt class="col-sm-4">Bergabung</dt><dd class="col-sm-8"><?= esc($user['created_at']) ?></dd>
                <dt class="col-sm-4">Login terakhir</dt><dd class="col-sm-8"><?= esc($user['last_login_at'] ?? '-') ?></dd>
            </dl>
        </div>
    </div>
    <p class="text-muted small mt-3">Halaman ini dilindungi filter <code>auth</code>: pengunjung yang belum login akan diarahkan ke halaman login.</p>
</div>
<?= $this->endSection() ?>
