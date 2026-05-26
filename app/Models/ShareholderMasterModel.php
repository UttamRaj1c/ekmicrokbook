<?php

namespace App\Models;

use CodeIgniter\Model;

class ShareholderMasterModel extends Model
{
    protected $table            = 'ekm_shareholder_master';
    protected $primaryKey       = 'shm_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cm_id', 'shm_name', 'shm_nick_name', 'shm_father_name', 'shm_mother_name', 'shm_spouse_name',
        'shm_pan', 'shm_dob', 'shm_guardian', 'shm_relationship', 'shm_passport_no', 'shm_country_code', 'shm_contact_no',
        'shm_email', 'shm_nationality', 'shm_category', 'shm_if_government', 'shm_resedential_status', 'shm_aadhar_card',
        'shm_photo_path', 'shm_signature_path', 'mr_id',  'shm_pan_doc',  'shm_passport_doc',  'shm_aadhar_doc', 'created_at','shm_plc_birth','shm_occu','shm_boarding','shm_dl','shm_voter','shm_gender','shm_promoter','shm_if_individual','shm_boarding_name','shm_din'
    ];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
       
    ];

    protected $validationMessages = [
      
    ];

    protected $skipValidation = false;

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

    public function getShareholderByClientId($cm_id)
    {
        return $this->where('cm_id', $cm_id)->findAll();
    }

    public function getShareholderByUserId($mr_id)
    {
        return $this->where('mr_id', $mr_id)->findAll();
    } 

}