<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneReadingNoticeModel extends Model
{
    protected $table      = 'workshop_minutes_zone_reading_notice';
    protected $primaryKey = 'zrn_id';

    protected $allowedFields = ['zrn_id', 'zrn_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zrn_id', 'ASC')->findAll();
    }
}