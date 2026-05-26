<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMeetingsModel extends Model
{
    protected $table      = 'workshop_meetings';
    protected $primaryKey = 'meeting_id';

    protected $allowedFields = ['cm_id', 'heading_id', 'heading', 'created_by', 'created_at'];


    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllMeetings()
    {
        return $this->orderBy('meeting_id', 'DESC')->findAll();
    }

    public function getMeetingsWithUser()
{
    return $this->select('workshop_meetings.*, users.mr_contact_name as created_by_name')
                ->join('ekm_master_reg AS users', 'users.mr_id = workshop_meetings.created_by', 'left')
                ->orderBy('meeting_id', 'DESC')
                ->findAll();
}

public function getMeetingsWithUserByClientId($clientId)
{
    return $this->select('workshop_meetings.*, users.mr_contact_name as created_by_name')
                ->join('ekm_master_reg AS users', 'users.mr_id = workshop_meetings.created_by', 'left')
                ->where('cm_id', $clientId)
                ->orderBy('meeting_id', 'DESC')
                ->findAll();


}

}