<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Run every minute from cron/Task Scheduler: php spark bookings:expire */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'Tiketin';
    protected $name        = 'bookings:expire';
    protected $description = 'Expire unpaid bookings past their deadline and release reserved stock.';

    public function run(array $params)
    {
        CLI::write('Expired bookings: ' . (new BookingService())->expireStale());
    }
}
