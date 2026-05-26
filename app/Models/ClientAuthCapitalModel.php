<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientAuthCapitalModel extends Model
{
    protected $table = 'clt_auth_capital';
    protected $primaryKey = 'clt_auth_cap_id';
    protected $allowedFields = ['cm_id', 'auth_cap_type', 'auth_cap_class', 'auth_no_shares', 'auth_cap_amount', 'auth_cap_distin_from', 'auth_cap_distin_to', 'created_by', 'created_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false; // Set to true if you have created_at/updated_at fields

    /**
     * Get authorized capital by MR ID
     */
    public function getByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }

    /**
     * Get authorized capital with capital master information
     */
    public function getWithCapitalInfo($mrId)
    {
        return $this->select('clt_auth_capital.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = clt_auth_capital.auth_cap_type')
                   ->where('clt_auth_capital.created_by', $mrId)
                   ->findAll();
    }

    /**
     * Get total authorized capital amount by MR ID
     */
    public function getTotalAuthCapital($mrId)
    {
        return $this->selectSum('TotAnmt')
                   ->where('created_by', $mrId)
                   ->get()
                   ->getRowArray();
    }

    public function getClientAuthCapitalByCmId($cm_id)
    {
        return $this->select('clt_auth_capital.*, cint_capital_details.cp_cap_rate, capital_class_master.cp_cl_name, capital_master.cp_name')
                ->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_auth_capital.auth_cap_class')

                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id')
                ->where('clt_auth_capital.cm_id', $cm_id)
                ->findAll();


        return $this->where('cm_id', $cm_id)->findAll();
    }

    public function getClientAuthCapitalByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }
    
}