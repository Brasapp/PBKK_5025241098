<div class="col-md-6 col-lg-4">
  <a href="<?= site_url('events/' . $e['slug']) ?>" class="card event-card h-100 text-decoration-none text-body">
    <img src="<?= poster_url($e['poster']) ?>" alt="Poster <?= esc($e['event_name']) ?>">
    <div class="card-body">
      <span class="badge text-bg-warning mb-2"><?= esc($e['category_name'] ?? 'Umum') ?></span>
      <h5 class="card-title mb-1"><?= esc($e['event_name']) ?></h5>
      <div class="small text-muted"><i class="bi bi-calendar3"></i> <?= tgl($e['event_date']) ?> · <?= substr($e['start_time'], 0, 5) ?></div>
      <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></div>
    </div>
  </a>
</div>
