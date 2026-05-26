<?php

namespace App\Models;

use CodeIgniter\Model;

class GstDetails extends Model
{
    protected $table            = 'ekm_gst_details';
    protected $primaryKey       = 'gst_d_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['gst_d_state','gst_d_gstin','gst_d_type_of_gst','gst_d_address_of_premises','gst_d_auth_person','gst_d_auth_mobile_no','gst_d_country_code','cm_id','mr_id','gst_d_add_effective_date','gst_d_add_heading_of_add','gst_d_add_1','gst_d_add_2','gst_d_add_pin_code','gst_d_add_country','gst_d_add_district','gst_d_add_city','gst_d_add_state','gst_d_registered_address','gst_d_registered_mail','gst_d_registered_mobile'];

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
