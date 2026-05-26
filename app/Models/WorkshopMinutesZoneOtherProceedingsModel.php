<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneOtherProceedingsModel extends Model
{
    protected $table      = 'workshop_minutes_zone_other_proceedings';
    protected $primaryKey = 'zop_id';

    protected $allowedFields = ['zop_id', 'zop_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zop_id', 'ASC')->findAll();
    }
}