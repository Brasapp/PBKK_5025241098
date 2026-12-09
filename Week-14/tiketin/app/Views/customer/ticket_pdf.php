<!doctype html>
<html><head><meta charset="utf-8"><style>
  body { font-family: DejaVu Sans, sans-serif; color: #0f172a; margin: 0; }
  .head { background: #123B72; color: #fff; padding: 14px 20px; }
  .head b { color: #F59E0B; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 4px 0; vertical-align: top; font-size: 12px; }
  .label { color: #64748b; width: 120px; }
  .qr { text-align: center; }
  .code { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
</style></head>
<body>
  <div class="head"><span style="font-size:20px;font-weight:bold">TIKET<b>IN</b></span> &nbsp; E-TICKET</div>
  <table style="margin:16px 20px;width:auto"><tr>
    <td style="width:340px">
      <div style="font-size:18px;font-weight:bold;margin-bottom:8px"><?= esc($t['event_name']) ?></div>
      <table>
        <tr><td class="label">No. Tiket</td><td class="code"><?= esc($t['ticket_code']) ?></td></tr>
        <tr><td class="label">No. Booking</td><td><?= esc($t['booking_code']) ?></td></tr>
        <tr><td class="label">Peserta</td><td><?= esc($t['attendee_name']) ?></td></tr>
        <tr><td class="label">Kategori</td><td><?= esc($t['ticket_name']) ?></td></tr>
        <tr><td class="label">Tanggal</td><td><?= tgl($t['event_date']) ?>, <?= substr($t['start_time'], 0, 5) ?><?= $t['end_time'] ? ' - ' . substr($t['end_time'], 0, 5) : '' ?> WIB</td></tr>
        <tr><td class="label">Lokasi</td><td><?= esc($t['venue']) ?><?= $t['address'] ? ', ' . esc($t['address']) : '' ?></td></tr>
        <tr><td class="label">Status</td><td><?= strtoupper(esc($t['status'])) ?></td></tr>
      </table>
    </td>
    <td class="qr" style="padding-left:20px"><img src="<?= $t['qr'] ?>" width="180" height="180"><br><small>Tunjukkan QR ini saat check-in</small></td>
  </tr></table>
</body></html>
