<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesZoneDetailsModel extends Model
{
    protected $table      = 'workshop_minutes_zone_details';
    protected $primaryKey = 'zd_id';

    protected $allowedFields = ['zd_id', 'zd_variable', 'zd_code',  'zd_code_id', 'created_by', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('zd_id', 'ASC')->findAll();
    }

    public function getZoneDetailsWithShortCodes()
    {
        return $this->select('workshop_minutes_zone_details.*, 
                            workshop_minutes_short_code.sc_caption, 
                            workshop_minutes_short_code.sc_field_type, 
                            workshop_minutes_short_code.sc_methodology')
                   ->join('workshop_minutes_short_code', 
                          'workshop_minutes_zone_details.zd_code_id = workshop_minutes_short_code.sc_id', 
                          'left')
                   ->orderBy('workshop_minutes_zone_details.zd_id', 'ASC')
                   ->findAll();
    }
}