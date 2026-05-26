<?php namespace App\Models;

use CodeIgniter\Model;

class AuditorMasterModel extends Model
{
    protected $table = 'auditor_master';
    protected $primaryKey = 'am_id';
    protected $allowedFields = [
        'mr_id',
        'aud_name',
        'aud_cs_cs',
        'aud_type',
        'aud_fm',
        'aud_pan',
        'aud_mail',
        'aud_contact',
        'aud_address',
        'aud_create_date',
        'aud_update_date'
    ];
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $validationRules = [];

    protected $validationMessages = [];


    public function getAuditorsByMrId($mrId)
    {
        //ordr by desc id
        return $this->where('mr_id', $mrId)->orderBy('am_id', 'desc')->findAll();
    }

}