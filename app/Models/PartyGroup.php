<?php

namespace App\Models;

use CodeIgniter\Model;

class PartyGroup extends Model
{
    protected $table            = 'ekm_party_group';
    protected $primaryKey       = 'gp_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['pt_gr_id','pt_gr_sub_id','cm_id','mr_id'];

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



 public function getPartyGroupData($clientId)
{
    return $this->db->table('ekm_party_group pg')
        ->select('pg.pt_gr_id, pg.pt_gr_sub_id, g.pt_gr_cate_name, s.pt_sub_cate_name')
        ->join('ekm_party_group_master g', 'g.pt_gr_id = pg.pt_gr_id', 'left')
        ->join('ekm_party_group_sub_master s', 's.pt_gr_sub_id = pg.pt_gr_sub_id', 'left')
        ->where('pg.cm_id', $clientId)
        ->get()
        ->getResultArray();
}


  

}
