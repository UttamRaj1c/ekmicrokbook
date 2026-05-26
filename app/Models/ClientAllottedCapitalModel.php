<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientAllottedCapitalModel extends Model
{
    protected $table = 'clt_allotted_capital';
    protected $primaryKey = 'clt_allotted_cap_id';
    protected $allowedFields = [
        'paid_cap_id',
        'cm_id', 
        'allotted_cap_type', 
        'allotted_cap_class',
        'allotted_no_shares',
        'allotted_cap_amount',
        'allotted_cap_distin_from',
        'allotted_cap_distin_to',
        'created_by',
        'created_at'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Get allotted capital by MR ID
     */
    public function getByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }

    /**
     * Get allotted capital with capital type information
     */
    public function getWithCapitalInfo($mrId)
    {
        return $this->select('clt_allotted_capital.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = clt_allotted_capital.allotted_cap_type')
                   ->where('clt_allotted_capital.created_by', $mrId)
                   ->findAll();
    }

    /**
     * Get total allotted capital amount by MR ID
     */
    public function getTotalAllottedCapital($mrId)
    {
        return $this->selectSum('allotted_cap_amount', 'total_allotted_amount')
                   ->where('created_by', $mrId)
                   ->get()
                   ->getRowArray();
    }

    /**
     * Get client allotted capital with detailed information
     */
    public function getClientAllottedCapitalByCmId($cm_id)
    {
        return $this->select('clt_allotted_capital.*, cint_capital_details.cp_cap_rate, 
                            capital_class_master.cp_cl_name, capital_master.cp_name')
                ->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_allotted_capital.allotted_cap_class')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id')
                ->where('clt_allotted_capital.cm_id', $cm_id)
                ->findAll();
    }

    /**
     * Get allotted capital summary for a client
     */
    public function getAllottedCapitalSummary($cm_id)
    {
        return $this->select('allotted_cap_type, allotted_cap_class, 
                            SUM(allotted_no_shares) as total_shares, 
                            SUM(allotted_cap_amount) as total_amount')
                   ->where('cm_id', $cm_id)
                   ->groupBy('allotted_cap_type, allotted_cap_class')
                   ->findAll();
    }

    /**
     * Get allotted capital by subscription ID (if related)
     */
    public function getBySubscriptionId($subscribedCapId)
    {
        return $this->where('subscribed_cap_id', $subscribedCapId)->findAll();
    }
}