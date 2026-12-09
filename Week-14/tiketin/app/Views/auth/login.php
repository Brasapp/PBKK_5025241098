<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5">
  <div class="card card-body p-4">
    <h1 class="h4 fw-bold mb-3">Masuk ke TIKETIN</h1>
    <?= form_open('auth/login') ?>
      <label class="form-label" for="email">Email</label>
      <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control mb-3" required autofocus>
      <label class="form-label" for="password">Password</label>
      <input id="password" type="password" name="password" class="form-control mb-3" required>
      <button class="btn btn-primary w-100">Masuk</button>
    <?= form_close() ?>
    <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
  </div>
</div></div>
<?= $this->endSection() ?>
