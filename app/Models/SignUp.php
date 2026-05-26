<?php

namespace App\Models;

use CodeIgniter\Model;

class SignUp extends Model
{
    protected $table            = 'ekm_master_reg';
    protected $primaryKey       = 'mr_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['mr_Usr_id', 'mr_passkey', 'mr_company_name','mr_dof','mr_gstin', 'mr_pan', 'mr_tan', 'mr_esic', 'mr_epf', 'mr_add1', 'mr_add2', 'mr_add3', 'mr_state', 'mr_pin_code', 'mr_contact_name', 'mr_contact_no', 'mr_contact_email', 'mr_Is_Email_Verified', 'mr_date_reg','mr_type_of_user','mr_name_of_service','mr_name_owner','mr_contact_owner','mr_email_owner','mr_country_code'];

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
