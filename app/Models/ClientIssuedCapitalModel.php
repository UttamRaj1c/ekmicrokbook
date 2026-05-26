<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientIssuedCapitalModel extends Model
{
    protected $table = 'clt_issued_capital';
    protected $primaryKey = 'clt_issued_cap_id';
    protected $allowedFields = ['paid_cap_id', 'cm_id', 'issued_cap_type', 'issued_cap_class', 'issued_no_shares', 
                               'issued_cap_amount', 'issued_cap_distin_from', 'issued_cap_distin_to', 
                               'created_by', 'created_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Get issued capital by MR ID
     */
    public function getByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }

    /**
     * Get issued capital with capital master information
     */
    public function getWithCapitalInfo($mrId)
    {
        return $this->select('clt_issued_capital.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = clt_issued_capital.issued_cap_type')
                   ->where('clt_issued_capital.created_by', $mrId)
                   ->findAll();
    }

    /**
     * Get total issued capital amount by MR ID
     */
    public function getTotalIssuedCapital($mrId)
    {
        return $this->selectSum('issued_cap_amount', 'TotIssuedAmt')
                   ->where('created_by', $mrId)
                   ->get()
                   ->getRowArray();
    }

    /**
     * Get client issued capital with detailed information
     */
    public function getClientIssuedCapitalByCmId($cm_id)
    {
        return $this->select('clt_issued_capital.*, cint_capital_details.cp_cap_rate, 
                            capital_class_master.cp_cl_name, capital_master.cp_name')
                ->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_issued_capital.issued_cap_class')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id')
                ->where('clt_issued_capital.cm_id', $cm_id)
                ->findAll();
    }

    /**
     * Get issued capital records by MR ID
     */
    public function getClientIssuedCapitalByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }
    
    /**
     * Get issued capital summary for a client
     */
    public function getIssuedCapitalSummary($cm_id)
    {
        return $this->select('issued_cap_type, issued_cap_class, SUM(issued_no_shares) as total_shares, 
                            SUM(issued_cap_amount) as total_amount')
                   ->where('cm_id', $cm_id)
                   ->groupBy('issued_cap_type, issued_cap_class')
                   ->findAll();
    }
}