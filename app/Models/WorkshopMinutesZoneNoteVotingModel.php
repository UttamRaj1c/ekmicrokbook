<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkshopMinutesZoneNoteVotingModel extends Model
{
    protected $table      = 'workshop_minutes_zone_note_voting';
    protected $primaryKey = 'znv_id';

    protected $allowedFields = ['znv_id', 'znv_content', 'created_by', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('znv_id', 'ASC')->findAll();
    }
}