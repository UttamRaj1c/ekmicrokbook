<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneQuorumModel extends Model
{
    protected $table      = 'workshop_minutes_zone_quorum';
    protected $primaryKey = 'zq_id';

    protected $allowedFields = ['zq_id', 'zq_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zq_id', 'ASC')->findAll();
    }
}