<?php

namespace App\Models;

use CodeIgniter\Model;

class ShareholderTransactionModel extends Model
{
    protected $table = 'ekm_shareh_qk_txn';
    protected $primaryKey = 'ekm_sh_txn_id';
    
    protected $allowedFields = [
        'shm_id',
        'mr_id',
        'cm_id',
        'ekm_sh_folio_prefix',
        'ekm_sh_folio_no',
        'capital_type',
        'capital_class',
        'shm_joint_holder',
        'name_of_nominee',
        'relation_of_nominee',
        'percentage_of_nominee',
        'divident_mandate',
        'shareholding_no',
        'created_at',
        'updated_at'
    ];

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true; // Handles created_at and updated_at automatically
    protected $dateFormat = 'datetime';
    
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = ''; // Not using soft deletes

    // Validation rules
    protected $validationRules = [
        'shm_id' => 'required|integer|is_not_unique[ekm_shareholder_master.shm_id]',
        'mr_id' => 'permit_empty|integer',
        'cm_id' => 'required|integer',
        'ekm_sh_folio_no' => 'required|max_length[255]',
        'capital_type' => 'required|in_list[Equity,Preference,Debenture,Other]',
        'No of shares' => 'required|decimal|greater_than[0]',
        'amt' => 'required|decimal|greater_than[0]',
        'Date_Since' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'shm_id' => [
            'required' => 'Shareholder ID is required',
            'integer' => 'Invalid Shareholder ID',
            'is_not_unique' => 'Shareholder does not exist'
        ],
        'capital_type' => [
            'in_list' => 'Please select a valid capital type'
        ],
        'No of shares' => [
            'decimal' => 'Number of shares must be a decimal value',
            'greater_than' => 'Number of shares must be greater than 0'
        ]
    ];

    protected $skipValidation = false;
    protected $beforeInsert = ['beforeInsert'];
    protected $beforeUpdate = ['beforeUpdate'];

    protected function beforeInsert(array $data): array
    {
        return $this->prepData($data);
    }

    protected function beforeUpdate(array $data): array
    {
        return $this->prepData($data);
    }

    protected function prepData(array $data): array
    {
        // Convert empty strings to null for optional fields
        $nullableFields = ['mr_id'];
        foreach ($nullableFields as $field) {
            if (isset($data['data'][$field]) && $data['data'][$field] === '') {
                $data['data'][$field] = null;
            }
        }
        
        return $data;
    }

    /**
     * Get transactions by shareholder ID
     */
    public function getByShareholderId(int $shmId, int $limit = 10)
    {
        return $this->where('shm_id', $shmId)
                   ->orderBy('Date_Since', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }

    /**
     * Get transactions by folio number
     */
    public function getByFolioNumber(string $folioNo)
    {
        return $this->where('ekm_sh_folio_no', $folioNo)
                   ->orderBy('created_at', 'DESC')
                   ->findAll();
    }

    /**
     * Get total shares by shareholder
     */
    public function getTotalShares(int $shmId): float
    {
        $result = $this->selectSum('`No of shares`', 'total_shares')
                      ->where('shm_id', $shmId)
                      ->first();
        
        return (float)($result['total_shares'] ?? 0);
    }

    /**
     * Get recent transactions with shareholder details
     */
    public function getRecentWithDetails(int $limit = 5)
    {
        return $this->select('ekm_shareh_qk_txn.*, shm.shm_name, shm.shm_nick_name')
                   ->join('ekm_shareholder_master shm', 'shm.shm_id = ekm_shareh_qk_txn.shm_id')
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }

    public function getClientMaxFolioNumber($cm_id)
{
    // Query to find the row with the maximum folio number for the given client ID
    return $this->select('ekm_sh_folio_prefix, MAX(ekm_sh_folio_no) AS max_folio_no')
                ->where('cm_id', $cm_id)
                ->groupBy('ekm_sh_folio_prefix') // Optional if you want to group by prefix
                ->first(); // Using first() to return only one row (the one with max folio_no)
}

public function getShareholderByClientId($cm_id)
{
    return $this->select('
            ekm_shareh_qk_txn.*, 
            ekm_shareholder_master.shm_name, 
            ekm_shareholder_master.shm_nick_name, 
            ekm_shareholder_master.shm_pan, 
            ekm_shareholder_master.shm_father_name, 
            ekm_shareholder_master.shm_dob, 
            ekm_shareholder_master.shm_contact_no, 
            ekm_shareholder_master.shm_email, 
            ekm_shareholder_master.shm_passport_no,
            capital_master.cp_name,
            capital_class_master.cp_cl_name,
            SUM(c.no_of_shares) AS total_no_of_shares,
            GROUP_CONCAT(c.certificate_no ORDER BY c.id ASC SEPARATOR ", ") AS certificate_nos
        ')
        ->join('ekm_shareholder_master', 'ekm_shareholder_master.shm_id = ekm_shareh_qk_txn.shm_id', 'left')
        ->join('capital_master', 'capital_master.cp_id = ekm_shareh_qk_txn.capital_type', 'left')
        ->join('capital_class_master', 'capital_class_master.cp_cl_id = ekm_shareh_qk_txn.capital_class', 'left')
        ->join('ekm_shareh_qk_txn_certificate_wise_details c', 'c.ekm_sh_txn_id = ekm_shareh_qk_txn.ekm_sh_txn_id', 'left')
        ->where('ekm_shareh_qk_txn.cm_id', $cm_id)
        ->groupBy('ekm_shareh_qk_txn.ekm_sh_txn_id') // group by main txn ID
        ->orderBy('ekm_shareh_qk_txn.created_at', 'DESC')
        ->findAll();
}



}