<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesZonePresenceModel extends Model
{
    protected $table      = 'workshop_minutes_zone_presence';
    protected $primaryKey = 'zp_id';

    protected $allowedFields = ['zp_id', 'zp_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zp_id', 'ASC')->findAll();
    }
}