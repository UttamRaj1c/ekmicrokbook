<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientMaster extends Model
{
    protected $table            = 'ekm_client_master';
    protected $primaryKey       = 'cm_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['cm_id','mr_id','cm_name','cm_nick_name','cm_pan','cm_tan','cm_cin','cm_mobile_no','cm_email','cm_credit_period','cm_contact_name','cm_contact_no','cm_email_ids','cm_designation','csm_id','cm_csm_id','ty_ct_tp_id','gm_pt_gr_id','cm_cate_1','cm_cate_2','cm_cate_3','cm_comp_type_id','cm_roc','cm_disposal_remark','cm_having_share','coc_id','cc_id','scc_id','toi_id','cm_date_of_incorporation','cm_type_of_company','cm_country_code','cm_std_code'];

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


   public function getClientsByMrId($mrId)
{
    return $this->where('mr_id', $mrId)->findAll();
}

   

   public function getUploadedFileById($fileId)
{
    return $this->db->get_where('client_uploaded_docs', ['id' => $fileId])->row();
}

public function deleteUploadedFileById($fileId)
{
    return $this->db->delete('client_uploaded_docs', ['id' => $fileId]);
}

 



    
}
