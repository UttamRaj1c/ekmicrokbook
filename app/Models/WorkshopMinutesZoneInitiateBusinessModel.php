<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneInitiateBusinessModel extends Model
{
    protected $table      = 'workshop_minutes_zone_initiate_business';
    protected $primaryKey = 'zib_id';

    protected $allowedFields = ['zib_id', 'zib_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zib_id', 'ASC')->findAll();
    }
}