<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesZoneChairpersonModel extends Model
{
    protected $table      = 'workshop_minutes_zone_chairperson';
    protected $primaryKey = 'zc_id';

    protected $allowedFields = ['zc_id', 'zc_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zc_id', 'ASC')->findAll();
    }
}