<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Check-in / Validasi QR</h1>
<div class="row g-4">
  <div class="col-lg-6"><div class="card card-body">
    <label class="form-label" for="event">Acara</label>
    <select id="event" class="form-select mb-3">
      <option value="">— Semua acara saya —</option>
      <?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['event_name']) ?> (<?= tgl($e['event_date']) ?>)</option><?php endforeach ?>
    </select>
    <div id="reader" class="mb-3"></div>
    <button id="startScan" class="btn btn-accent mb-3"><i class="bi bi-camera"></i> Aktifkan kamera</button>
    <?= form_open('admin/checkin', ['id' => 'manualForm', 'class' => 'input-group']) ?>
      <input type="hidden" name="event_id" id="manualEvent">
      <input name="token" id="token" class="form-control" placeholder="Atau tempel token QR" required aria-label="Token QR">
      <button class="btn btn-primary">Validasi</button>
    <?= form_close() ?>
  </div></div>
  <div class="col-lg-6">
    <div id="result" class="card card-body mb-4 d-none" aria-live="polite"></div>
    <div class="card card-body"><h2 class="h6 fw-semibold">Riwayat Check-in</h2>
      <div class="table-responsive"><table class="table table-sm small">
        <thead><tr><th>Waktu</th><th>Tiket</th><th>Peserta</th><th>Acara</th><th>Petugas</th><th>Hasil</th></tr></thead>
        <tbody><?php foreach ($history as $h): ?>
          <tr><td><?= tgl($h['checkin_time'], true) ?></td><td><?= esc($h['ticket_code']) ?></td><td><?= esc($h['attendee_name']) ?></td><td><?= esc($h['event_name']) ?></td><td><?= esc($h['officer_name']) ?></td><td><?= status_badge($h['status']) ?></td></tr>
        <?php endforeach ?></tbody>
      </table></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
  const ev = document.getElementById('event'), box = document.getElementById('result');
  const csrfName = '<?= csrf_token() ?>';
  let csrf = document.querySelector('meta[name=csrf-token]').content, busy = false, last = '';
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  async function validate(token) {
    if (busy || token === last) return;
    busy = true; last = token;
    const body = new URLSearchParams({ token, event_id: ev.value, [csrfName]: csrf });
    const res = await fetch('<?= site_url('admin/checkin') ?>', { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const r = await res.json(); csrf = r.csrf || csrf;
    const t = r.ticket;
    box.className = 'card card-body mb-4 text-white ' + (r.ok ? 'bg-success' : 'bg-danger');
    box.innerHTML = `<div class="fs-4 fw-bold"><i class="bi bi-${r.ok ? 'check-circle' : 'x-octagon'}"></i> ${esc(r.message)}</div>` +
      (t ? `<div>${esc(t.attendee_name)} · ${esc(t.ticket_name)}</div><div class="small">${esc(t.ticket_code)} · ${esc(t.event_name)} · status: ${esc(t.status)}</div>` : '');
    busy = false;
    setTimeout(() => last = '', 3000); // allow re-scan of the same code after 3s
  }

  document.getElementById('startScan').addEventListener('click', e => {
    e.target.remove();
    new Html5Qrcode('reader').start({ facingMode: 'environment' }, { fps: 10, qrbox: 250 }, validate)
      .catch(err => { box.className = 'card card-body mb-4 bg-warning'; box.textContent = 'Kamera tidak tersedia: ' + err; });
  });
  document.getElementById('manualForm').addEventListener('submit', e => {
    e.preventDefault(); last = ''; validate(document.getElementById('token').value.trim());
  });
  ev.addEventListener('change', () => document.getElementById('manualEvent').value = ev.value);
</script>
<?= $this->endSection() ?>
