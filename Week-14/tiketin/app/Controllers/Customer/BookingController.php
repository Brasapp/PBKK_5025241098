<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Services\BookingService;
use App\Services\ServiceException;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookingController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireStale();

        return view('customer/bookings', [
            'bookings' => model('BookingModel')->select('bookings.*, e.event_name, e.event_date')
                ->join('events e', 'e.id = bookings.event_id')
                ->where('user_id', $this->user['id'])->orderBy('bookings.id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id'       => 'required|is_natural_no_zero',
            'customer_name'  => 'required|max_length[100]',
            'customer_email' => 'required|valid_email|max_length[150]',
            'customer_phone' => 'permit_empty|max_length[30]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $booking = (new BookingService())->create(
                (int) $this->user['id'],
                (int) $this->request->getPost('event_id'),
                (array) $this->request->getPost('qty'),
                [
                    'name'  => $this->request->getPost('customer_name'),
                    'email' => $this->request->getPost('customer_email'),
                    'phone' => $this->request->getPost('customer_phone'),
                ]
            );
        } catch (ServiceException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with('success', 'Booking dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    public function show(string $code)
    {
        (new BookingService())->expireStale();
        $booking = $this->mine($code);
        $db      = db_connect();

        return view('customer/booking_show', [
            'booking'  => $booking,
            'items'    => $db->table('booking_items bi')->select('bi.*, t.ticket_name')
                ->join('ticket_categories t', 't.id = bi.ticket_category_id')->where('bi.booking_id', $booking['id'])->get()->getResultArray(),
            'payments' => model('PaymentModel')->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->findAll(),
            'tickets'  => $db->table('e_tickets t')->select('t.*')->join('booking_items bi', 'bi.id = t.booking_item_id')
                ->where('bi.booking_id', $booking['id'])->get()->getResultArray(),
            'methods'  => config('Tiketin')->paymentMethods,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = $this->mine($code);
        if ((new BookingService())->release((int) $booking['id'], 'cancelled')) {
            ActivityLogModel::log($this->user['id'], 'booking.cancel', "Booking {$code} dibatalkan");

            return redirect()->back()->with('success', 'Booking dibatalkan dan tiket dikembalikan ke stok.');
        }

        return redirect()->back()->with('error', 'Booking tidak dapat dibatalkan.');
    }

    private function mine(string $code): array
    {
        $booking = model('BookingModel')->select('bookings.*, e.event_name, e.event_date, e.start_time, e.venue, e.slug')
            ->join('events e', 'e.id = bookings.event_id')
            ->where(['booking_code' => $code, 'user_id' => $this->user['id']])->first();

        return $booking ?? throw PageNotFoundException::forPageNotFound();
    }
}
