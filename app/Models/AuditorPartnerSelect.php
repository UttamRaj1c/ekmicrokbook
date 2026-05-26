<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditorPartnerSelect extends Model
{
    protected $table            = 'auditor_partner_master';
    protected $primaryKey       = 'apm_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['am_px_id','apm_pan','apm_email','mr_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


    public function getPartnerDetails($mrId)
{
    return $this->select('auditor_partner_master.*, auditor_partner.*')
                ->join('auditor_partner', 'auditor_partner.am_px_id = auditor_partner_master.am_px_id')
                ->where('auditor_partner_master.mr_id', $mrId)
                ->findAll();
}





}
