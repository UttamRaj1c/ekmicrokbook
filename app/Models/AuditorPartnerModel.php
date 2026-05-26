<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditorPartnerModel extends Model
{
    protected $table = 'auditor_partner';
    protected $primaryKey = 'am_px_id';

    protected $allowedFields = [
        'mr_id',
        'aud_own_name',
        'aud_own_contact',
        'aud_own_email',
        'am_id'
    ];

    protected $useTimestamps = false; 

    public function getPartnerByMrId($mrId)
    {
        //get order by desc
        return $this->where('mr_id', $mrId)->orderBy('am_px_id', 'desc')->findAll();
    }
    
}
