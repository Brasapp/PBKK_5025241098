<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Profil</h1>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card card-body mb-4">
      <h2 class="h5 fw-semibold">Data Akun</h2>
      <?= form_open('customer/profile') ?>
        <div class="mb-2"><label class="form-label" for="name">Nama</label><input id="name" name="name" class="form-control" value="<?= esc($account['name']) ?>" required></div>
        <div class="mb-2"><label class="form-label" for="email">Email</label><input id="email" class="form-control" value="<?= esc($account['email']) ?>" disabled></div>
        <div class="mb-3"><label class="form-label" for="phone">No. HP</label><input id="phone" name="phone" class="form-control" value="<?= esc($account['phone']) ?>"></div>
        <button class="btn btn-primary">Simpan</button>
      <?= form_close() ?>
    </div>
    <div class="card card-body">
      <h2 class="h5 fw-semibold">Ubah Password</h2>
      <?= form_open('customer/profile/password') ?>
        <input type="password" name="current" class="form-control mb-2" placeholder="Password lama" required aria-label="Password lama">
        <input type="password" name="password" class="form-control mb-2" placeholder="Password baru (min. 8)" minlength="8" required aria-label="Password baru">
        <input type="password" name="password_confirm" class="form-control mb-3" placeholder="Ulangi password baru" required aria-label="Ulangi password">
        <button class="btn btn-primary">Ubah Password</button>
      <?= form_close() ?>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card card-body">
      <h2 class="h5 fw-semibold">Riwayat Aktivitas</h2>
      <ul class="list-group list-group-flush small">
        <?php foreach ($activities as $a): ?>
          <li class="list-group-item d-flex justify-content-between"><span><?= esc($a['description']) ?></span><span class="text-muted"><?= tgl($a['created_at'], true) ?></span></li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
