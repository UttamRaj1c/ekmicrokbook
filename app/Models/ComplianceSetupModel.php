<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplianceSetupModel extends Model
{
    protected $table            = 'ekm_compliance_set_master';
    protected $primaryKey       = 'csm_m_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['csm_m_name','csm_m_r_f_filling','csm_m_purpose','csm_m_timeline','pt_gr_id','csm_m_private_limited','csm_m_public_limited','csm_m_opc','csm_m_small_compnay','csm_m_listed','csm_m_nidhi','csm_m_nbfc','csm_m_llp','cm_id','mr_id'];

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



}
