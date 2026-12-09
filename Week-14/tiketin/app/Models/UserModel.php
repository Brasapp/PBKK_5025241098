<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $returnType     = 'array';
    protected $allowedFields  = ['role_id', 'name', 'email', 'password', 'phone', 'status'];
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
}
