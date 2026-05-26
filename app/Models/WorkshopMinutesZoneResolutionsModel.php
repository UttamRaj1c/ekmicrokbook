<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneResolutionsModel extends Model
{
    protected $table      = 'workshop_minutes_zone_resolutions';
    protected $primaryKey = 'zr_id';

    protected $allowedFields = ['zr_id', 'zr_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zr_id', 'ASC')->findAll();
    }
}