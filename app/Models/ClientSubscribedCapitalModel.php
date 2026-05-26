<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientSubscribedCapitalModel extends Model
{
    protected $table = 'clt_subscribed_capital';
    protected $primaryKey = 'clt_subscribed_cap_id';
    protected $allowedFields = [
        'paid_cap_id',
        'cm_id', 
        'subscribed_cap_type', 
        'subscribed_cap_class',
        'subscribed_no_shares',
        'subscribed_cap_amount',
        'subscribed_cap_distin_from',
        'subscribed_cap_distin_to',
        'created_by',
        'created_at'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Get subscribed capital by MR ID
     */
    public function getByMrId($mrId)
    {
        return $this->where('created_by', $mrId)->findAll();
    }

    /**
     * Get subscribed capital with capital type information
     */
    public function getWithCapitalInfo($mrId)
    {
        return $this->select('clt_subscribed_capital.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = clt_subscribed_capital.subscribed_cap_type')
                   ->where('clt_subscribed_capital.created_by', $mrId)
                   ->findAll();
    }

    /**
     * Get total subscribed capital amount by MR ID
     */
    public function getTotalSubscribedCapital($mrId)
    {
        return $this->selectSum('subscribed_cap_amount', 'total_subscribed_amount')
                   ->where('created_by', $mrId)
                   ->get()
                   ->getRowArray();
    }

    /**
     * Get client subscribed capital with detailed information
     */
    public function getClientSubscribedCapitalByCmId($cm_id)
    {
        return $this->select('clt_subscribed_capital.*, cint_capital_details.cp_cap_rate, 
                            capital_class_master.cp_cl_name, capital_master.cp_name')
                ->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_subscribed_capital.subscribed_cap_class')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id')
                ->where('clt_subscribed_capital.cm_id', $cm_id)
                ->findAll();
    }

    /**
     * Get subscribed capital summary for a client
     */
    public function getSubscribedCapitalSummary($cm_id)
    {
        return $this->select('subscribed_cap_type, subscribed_cap_class, 
                            SUM(subscribed_no_shares) as total_shares, 
                            SUM(subscribed_cap_amount) as total_amount')
                   ->where('cm_id', $cm_id)
                   ->groupBy('subscribed_cap_type, subscribed_cap_class')
                   ->findAll();
    }
}