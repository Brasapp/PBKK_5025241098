<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6">
  <div class="card card-body p-4">
    <h1 class="h4 fw-bold mb-3">Buat Akun</h1>
    <?= form_open('auth/register') ?>
      <div class="mb-3"><label class="form-label" for="name">Nama lengkap</label><input id="name" name="name" value="<?= esc(old('name')) ?>" class="form-control" required></div>
      <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required></div>
      <div class="mb-3"><label class="form-label" for="phone">No. HP</label><input id="phone" name="phone" value="<?= esc(old('phone')) ?>" class="form-control"></div>
      <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" for="pw">Password (min. 8)</label><input id="pw" type="password" name="password" class="form-control" minlength="8" required></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="pw2">Ulangi password</label><input id="pw2" type="password" name="password_confirm" class="form-control" required></div>
      </div>
      <button class="btn btn-primary w-100">Daftar</button>
    <?= form_close() ?>
    <p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
  </div>
</div></div>
<?= $this->endSection() ?>
