<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientPaidCapitalModel extends Model
{
    protected $table = 'clt_paid_capital';
    protected $primaryKey = 'clt_paid_cap_id';
    protected $allowedFields = ['cm_id', 'paid_cap_type', 'paid_cap_class', 'paid_no_shares', 
                               'paid_cap_amount', 'paid_cap_distin_from', 'paid_cap_distin_to', 
                               'created_by', 'created_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Get paid capital by MR ID
     */
    public function getByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }

    /**
     * Get paid capital with capital master information
     */
    public function getWithCapitalInfo($mrId)
    {
        return $this->select('clt_paid_capital.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = clt_paid_capital.paid_cap_type')
                   ->where('clt_paid_capital.created_by', $mrId)
                   ->findAll();
    }

    /**
     * Get total paid capital amount by MR ID
     */
    public function getTotalPaidCapital($mrId)
    {
        return $this->selectSum('paid_cap_amount', 'TotPaidAmt')
                   ->where('created_by', $mrId)
                   ->get()
                   ->getRowArray();
    }

    /**
     * Get client paid capital with detailed information
     */
    public function getClientPaidCapitalByCmId($cm_id)
    {
        return $this->select('clt_paid_capital.*, cint_capital_details.cp_cap_rate, 
                            capital_class_master.cp_cl_name, capital_master.cp_name')
                ->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_paid_capital.paid_cap_class')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id')
                ->where('clt_paid_capital.cm_id', $cm_id)
                ->findAll();
    }

    /**
     * Get paid capital records by MR ID
     */
    public function getClientPaidCapitalByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }
    
    /**
     * Get paid capital summary for a client
     */
    public function getPaidCapitalSummary($cm_id)
    {
        return $this->select('paid_cap_type, paid_cap_class, SUM(paid_no_shares) as total_shares, 
                            SUM(paid_cap_amount) as total_amount')
                   ->where('cm_id', $cm_id)
                   ->groupBy('paid_cap_type, paid_cap_class')
                   ->findAll();
    }
}