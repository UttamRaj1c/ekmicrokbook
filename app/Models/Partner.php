<?php

namespace App\Models;

use CodeIgniter\Model;

class Partner extends Model
{
    protected $table            = 'ekm_partners_btn';
    protected $primaryKey       = 'llp_p_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // ❗ Corrected: Removed extra spaces inside one of the field names
    protected $allowedFields    = [
        'dm_id',
        'llp_folio_no',
        'llp_contribution',
        'llp_amt_of_contribution', // ✅ Removed extra space here
        'llp_profit',
        'llp_date_since',
        'cm_id',
        'mr_id',
        'shm_id'
    ];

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

    // 🔹 Fetch with Director Info
    public function getPartnersWithDirectors($clientId)
    {
        return $this->select('ekm_partners_btn.*, ekm_director_master.dm_name, ekm_director_master.dm_nick_name, ekm_director_master.dm_father_name')
                    ->join('ekm_director_master', 'ekm_director_master.dm_id = ekm_partners_btn.dm_id', 'left')
                    ->where('ekm_partners_btn.cm_id', $clientId)
                    ->findAll();
    }

    // 🔹 Fetch with Shareholder Info
    public function getPartnersWithShareholder($clientId)
    {
        return $this->select('ekm_partners_btn.*, ekm_shareholder_master.shm_name, ekm_shareholder_master.shm_nick_name, ekm_shareholder_master.shm_father_name')
                    ->join('ekm_shareholder_master', 'ekm_shareholder_master.shm_id = ekm_partners_btn.shm_id', 'left')
                    ->where('ekm_partners_btn.cm_id', $clientId)
                    ->findAll();
    }
}
