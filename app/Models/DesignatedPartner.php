<?php

namespace App\Models;

use CodeIgniter\Model;

class DesignatedPartner extends Model
{
    protected $table            = 'ekm_desinated_partners';
    protected $primaryKey       = 'llp_dp_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['dm_id','llp_date_of_app','cm_id','mr_id'];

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


    public function getDesignatedWithDirectors($clientId)
    {
        return $this->select('ekm_desinated_partners.*, ekm_director_master.dm_name, ekm_director_master.dm_nick_name, ekm_director_master.dm_father_name, ekm_director_master.dm_din')
                    ->join('ekm_director_master', 'ekm_director_master.dm_id = ekm_desinated_partners.dm_id', 'left')->where('ekm_desinated_partners.cm_id', $clientId)
                    ->findAll();
    }
}
