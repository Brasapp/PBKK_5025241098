<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table          = 'check_ins';
    protected $returnType     = 'array';
    protected $allowedFields  = ['e_ticket_id', 'officer_id', 'checkin_time', 'status'];
    protected $useSoftDeletes = false;
    protected $useTimestamps  = false;
}
