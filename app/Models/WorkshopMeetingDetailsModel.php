<?php
namespace App\Models;

use CodeIgniter\Model;

class WorkshopMeetingDetailsModel extends Model
{
    protected $table            = 'workshop_meetings_details';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'meeting_id', 'zone_id', 'refference_id', 'details',
        'created_by', 'created_at', 'updated_by'
    ];
    public $useTimestamps = false;
}

