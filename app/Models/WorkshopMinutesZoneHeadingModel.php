<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesZoneHeadingModel extends Model
{
    protected $table      = 'workshop_minutes_zone_heading';
    protected $primaryKey = 'zh_id';

    protected $allowedFields = ['zh_id', 'zh_content', 'created_by', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zh_id', 'ASC')->findAll();
    }

}