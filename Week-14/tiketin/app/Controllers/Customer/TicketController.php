<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\QRCodeService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;

class TicketController extends BaseController
{
    public function index()
    {
        $qr = new QRCodeService();

        return view('customer/tickets', [
            'tickets' => array_map(
                static fn ($t) => $t + ['qr' => $t['status'] === 'valid' ? $qr->dataUri($t['qr_token']) : null],
                $this->query()->orderBy('e.event_date')->get()->getResultArray()
            ),
        ]);
    }

    public function pdf(string $code)
    {
        $ticket = $this->query()->where('t.ticket_code', $code)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
        $ticket['qr'] = (new QRCodeService())->dataUri($ticket['qr_token']);

        $pdf = new Dompdf();
        $pdf->loadHtml(view('customer/ticket_pdf', ['t' => $ticket]));
        $pdf->setPaper('A5', 'landscape');
        $pdf->render();

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"e-ticket-{$code}.pdf\"")
            ->setBody($pdf->output());
    }

    /** E-tickets of the logged-in customer only. */
    private function query()
    {
        return db_connect()->table('e_tickets t')
            ->select('t.*, b.booking_code, e.event_name, e.event_date, e.start_time, e.end_time, e.venue, e.address, tc.ticket_name')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->where('b.user_id', $this->user['id']);
    }
}
