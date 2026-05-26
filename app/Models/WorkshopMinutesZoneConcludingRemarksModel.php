<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneConcludingRemarksModel extends Model
{
    protected $table      = 'workshop_minutes_zone_concluding_remarks';
    protected $primaryKey = 'zcr_id';

    protected $allowedFields = ['zcr_id', 'zcr_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zcr_id', 'ASC')->findAll();
    }
}