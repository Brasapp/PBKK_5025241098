<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'activity', 'description', 'ip_address'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    /** Audit trail (NFR-015). */
    public static function log(?int $userId, string $activity, string $description = ''): void
    {
        (new self())->insert([
            'user_id'     => $userId,
            'activity'    => $activity,
            'description' => mb_substr($description, 0, 255),
            'ip_address'  => is_cli() ? 'cli' : service('request')->getIPAddress(),
        ]);
    }
}
