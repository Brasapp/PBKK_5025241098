<?php

namespace App\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Reports (PRD 4.8). Each report is a title, headers and rows, so one exporter serves PDF and Excel.
 * Organizers only ever see their own events.
 */
class ReportService
{
    public const TYPES = [
        'events'     => 'Daftar Acara',
        'sales'      => 'Penjualan per Kategori Tiket',
        'revenue'    => 'Pendapatan per Acara',
        'payments'   => 'Transaksi Pembayaran',
        'attendees'  => 'Daftar Peserta',
        'attendance' => 'Kehadiran Peserta',
    ];

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /** @return array{title:string,headers:list<string>,rows:list<list<mixed>>} */
    public function build(string $type, array $user, ?string $from = null, ?string $to = null): array
    {
        if (! isset(self::TYPES[$type])) {
            throw new ServiceException('Jenis laporan tidak dikenal.');
        }
        $scope = function (BaseBuilder $b, ?string $dateCol) use ($user, $from, $to): BaseBuilder {
            $b->where('e.deleted_at', null);
            if ($user['role'] !== 'admin') {
                $b->where('e.organizer_id', $user['id']);
            }
            if ($dateCol && $from) {
                $b->where("{$dateCol} >=", $from . ' 00:00:00');
            }
            if ($dateCol && $to) {
                $b->where("{$dateCol} <=", $to . ' 23:59:59');
            }

            return $b;
        };

        $tc = $this->db->prefixTable('ticket_categories');

        [$headers, $b] = match ($type) {
            'events' => [
                ['Acara', 'Kategori', 'Tanggal', 'Lokasi', 'Status', 'Kuota', 'Terjual'],
                $scope($this->db->table('events e')
                    ->select('e.event_name, c.category_name, e.event_date, e.venue, e.status')
                    ->select("(SELECT COALESCE(SUM(quota),0) FROM {$tc} t WHERE t.event_id = e.id AND t.deleted_at IS NULL) AS quota", false)
                    ->select("(SELECT COALESCE(SUM(sold_qty),0) FROM {$tc} t WHERE t.event_id = e.id AND t.deleted_at IS NULL) AS sold", false)
                    ->join('event_categories c', 'c.id = e.category_id', 'left')
                    ->orderBy('e.event_date', 'DESC'), 'e.event_date'),
            ],
            'sales' => [
                ['Acara', 'Kategori Tiket', 'Harga', 'Kuota', 'Terjual', 'Pendapatan'],
                $scope($this->db->table('ticket_categories t')
                    ->select('e.event_name, t.ticket_name, t.price, t.quota')
                    ->select('COALESCE(SUM(CASE WHEN b.status = \'paid\' THEN bi.quantity END),0) AS sold', false)
                    ->select('COALESCE(SUM(CASE WHEN b.status = \'paid\' THEN bi.subtotal END),0) AS revenue', false)
                    ->join('events e', 'e.id = t.event_id')
                    ->join('booking_items bi', 'bi.ticket_category_id = t.id', 'left')
                    ->join('bookings b', 'b.id = bi.booking_id', 'left')
                    ->where('t.deleted_at', null)
                    ->groupBy('t.id, e.event_name, t.ticket_name, t.price, t.quota')
                    ->orderBy('e.event_name'), null),
            ],
            'revenue' => [
                ['Acara', 'Booking Lunas', 'Pendapatan Tiket', 'Biaya Admin', 'Total'],
                $scope($this->db->table('bookings b')
                    ->select('e.event_name, COUNT(b.id) AS bookings, SUM(b.subtotal) AS subtotal, SUM(b.admin_fee) AS fee, SUM(b.total_amount) AS total')
                    ->join('events e', 'e.id = b.event_id')
                    ->where('b.status', 'paid')
                    ->groupBy('e.id, e.event_name')
                    ->orderBy('total', 'DESC'), 'b.booking_date'),
            ],
            'payments' => [
                ['Referensi', 'Booking', 'Acara', 'Metode', 'Jumlah', 'Status', 'Dibuat', 'Dibayar'],
                $scope($this->db->table('payments p')
                    ->select('p.payment_reference, b.booking_code, e.event_name, p.payment_method, p.amount, p.payment_status, p.created_at, p.paid_at')
                    ->join('bookings b', 'b.id = p.booking_id')
                    ->join('events e', 'e.id = b.event_id')
                    ->orderBy('p.created_at', 'DESC'), 'p.created_at'),
            ],
            'attendees' => [
                ['Kode Tiket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Booking', 'Status'],
                $scope($this->db->table('e_tickets et')
                    ->select('et.ticket_code, et.attendee_name, et.attendee_email, e.event_name, t.ticket_name, b.booking_code, et.status')
                    ->join('booking_items bi', 'bi.id = et.booking_item_id')
                    ->join('bookings b', 'b.id = bi.booking_id')
                    ->join('events e', 'e.id = b.event_id')
                    ->join('ticket_categories t', 't.id = bi.ticket_category_id')
                    ->orderBy('e.event_name'), 'et.issued_at'),
            ],
            'attendance' => [
                ['Acara', 'Tanggal', 'Tiket Terbit', 'Hadir', 'Belum Hadir', 'Kehadiran (%)'],
                $scope($this->db->table('events e')
                    ->select('e.event_name, e.event_date, COUNT(et.id) AS issued')
                    ->select('COALESCE(SUM(CASE WHEN et.status = \'used\' THEN 1 ELSE 0 END),0) AS used', false)
                    ->join('bookings b', 'b.event_id = e.id', 'left')
                    ->join('booking_items bi', 'bi.booking_id = b.id', 'left')
                    ->join('e_tickets et', 'et.booking_item_id = bi.id', 'left')
                    ->groupBy('e.id, e.event_name, e.event_date')
                    ->orderBy('e.event_date', 'DESC'), 'e.event_date'),
            ],
        };

        $rows = array_map('array_values', $b->get()->getResultArray());
        if ($type === 'attendance') {
            $rows = array_map(static fn ($r) => [$r[0], $r[1], (int) $r[2], (int) $r[3], $r[2] - $r[3], $r[2] ? round($r[3] / $r[2] * 100, 1) : 0], $rows);
        }

        return ['title' => self::TYPES[$type], 'headers' => $headers, 'rows' => $rows];
    }

    public function pdf(array $report): string
    {
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reports/pdf', $report));
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return $pdf->output();
    }

    public function xlsx(array $report): string
    {
        $book  = new Spreadsheet();
        $sheet = $book->getActiveSheet();
        $sheet->setTitle(mb_substr($report['title'], 0, 31));
        $sheet->fromArray([$report['headers'], ...$report['rows']]);
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        foreach (range(1, count($report['headers'])) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }
        $tmp = tempnam(sys_get_temp_dir(), 'rpt');
        (new Xlsx($book))->save($tmp);
        $bytes = file_get_contents($tmp);
        unlink($tmp);

        return $bytes;
    }
}
