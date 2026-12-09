<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $u = session('user'); ?>
<div class="row g-4">
  <div class="col-lg-7">
    <img src="<?= poster_url($event['poster']) ?>" class="img-fluid rounded-4 mb-3 w-100" alt="Poster <?= esc($event['event_name']) ?>">
    <span class="badge text-bg-warning"><?= esc($event['category_name']) ?></span>
    <h1 class="h2 fw-bold mt-2"><?= esc($event['event_name']) ?></h1>
    <ul class="list-unstyled text-muted">
      <li><i class="bi bi-calendar3"></i> <?= tgl($event['event_date']) ?>, <?= substr($event['start_time'], 0, 5) ?><?= $event['end_time'] ? ' – ' . substr($event['end_time'], 0, 5) : '' ?> WIB</li>
      <li><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?><?= $event['address'] ? ', ' . esc($event['address']) : '' ?></li>
      <li><i class="bi bi-person-badge"></i> Penyelenggara: <?= esc($event['organizer_name']) ?></li>
    </ul>
    <div class="card card-body"><?= nl2br(esc($event['description'])) ?></div>
  </div>
  <div class="col-lg-5">
    <div class="card card-body sticky-top" style="top:80px">
      <h2 class="h5 fw-semibold">Pilih Tiket</h2>
      <?= form_open('customer/bookings', ['id' => 'bookingForm']) ?>
      <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
      <?php $now = date('Y-m-d H:i:s'); foreach ($tickets as $t):
        $avail  = available($t);
        $onSale = (! $t['sale_start'] || $now >= $t['sale_start']) && (! $t['sale_end'] || $now <= $t['sale_end']); ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
          <div>
            <div class="fw-semibold"><?= esc($t['ticket_name']) ?></div>
            <div class="text-primary fw-bold"><?= rupiah($t['price']) ?></div>
            <div class="small text-muted">
              <?php if (! $onSale): ?>Penjualan <?= $t['sale_start'] && $now < $t['sale_start'] ? 'dibuka ' . tgl($t['sale_start'], true) : 'ditutup' ?>
              <?php elseif ($avail === 0): ?><span class="text-danger fw-semibold">Habis</span>
              <?php else: ?>Sisa <?= $avail ?> · maks <?= $t['max_per_order'] ?>/pesanan<?php endif ?>
            </div>
          </div>
          <input type="number" name="qty[<?= $t['id'] ?>]" class="form-control qty" style="width:80px" min="0" value="0"
                 max="<?= min($avail, $t['max_per_order']) ?>" data-price="<?= $t['price'] ?>" aria-label="Jumlah <?= esc($t['ticket_name']) ?>"
                 <?= ($avail === 0 || ! $onSale) ? 'disabled' : '' ?>>
        </div>
      <?php endforeach ?>
      <?php if (! $tickets): ?><p class="text-muted">Tiket belum tersedia.</p><?php endif ?>

      <?php if ($u): ?>
        <h3 class="h6 fw-semibold mt-3">Data Pemesan</h3>
        <input name="customer_name" class="form-control mb-2" value="<?= esc(old('customer_name', $u['name'])) ?>" placeholder="Nama lengkap" required aria-label="Nama">
        <input name="customer_email" type="email" class="form-control mb-2" value="<?= esc(old('customer_email', $u['email'])) ?>" placeholder="Email" required aria-label="Email">
        <input name="customer_phone" class="form-control mb-2" value="<?= esc(old('customer_phone')) ?>" placeholder="No. HP (opsional)" aria-label="No HP">
      <?php endif ?>

      <dl class="row small mt-3 mb-2">
        <dt class="col-6 fw-normal">Subtotal</dt><dd class="col-6 text-end" id="subtotal">Rp0</dd>
        <dt class="col-6 fw-normal">Biaya admin</dt><dd class="col-6 text-end"><?= rupiah($fee) ?></dd>
        <dt class="col-6">Total</dt><dd class="col-6 text-end fw-bold" id="total"><?= rupiah($fee) ?></dd>
      </dl>
      <?php if ($u): ?>
        <button class="btn btn-accent w-100 btn-lg" <?= $tickets ? '' : 'disabled' ?>><i class="bi bi-cart-check"></i> Pesan Sekarang</button>
      <?php else: ?>
        <a href="<?= site_url('login') ?>" class="btn btn-accent w-100 btn-lg">Masuk untuk memesan</a>
      <?php endif ?>
      <?= form_close() ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  const fee = <?= (float) $fee ?>, fmt = n => 'Rp' + n.toLocaleString('id-ID');
  document.querySelectorAll('.qty').forEach(i => i.addEventListener('input', () => {
    let sub = 0; document.querySelectorAll('.qty').forEach(q => sub += (+q.value || 0) * q.dataset.price);
    document.getElementById('subtotal').textContent = fmt(sub);
    document.getElementById('total').textContent = fmt(sub + fee);
  }));
</script>
<?= $this->endSection() ?>
