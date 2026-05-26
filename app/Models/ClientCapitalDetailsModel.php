<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientCapitalDetailsModel extends Model
{
    protected $table = 'cint_capital_details';
    protected $primaryKey = 'cp_dt_id';
    protected $allowedFields = ['cp_id', 'cm_id', 'cp_cap_class', 'cp_cap_rate', 'mr_id'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $dateFormat = 'datetime';
    protected $validationRules = [
        'cp_id' => 'required|numeric',
        'cm_id' => 'required|numeric',
        'cp_cap_class' => 'required',
        'cp_cap_rate' => 'required|numeric',
        'mr_id' => 'required|numeric'
    ];
    protected $validationMessages = [
        'cp_cap_class' => [
            'in_list' => 'Capital class must be either Equity or Preferential'
        ]
    ];

    /**
     * Get capital details by client/mr ID
     */
    public function getByClientMrId($cm_id, $mr_id)
    {
        return $this->where(['cm_id' => $cm_id, 'mr_id' => $mr_id])
                   ->orderBy('cp_dt_id', 'DESC')
                   ->findAll();
    }

    public function getWithCapitalInfo($conditions = [])
    {
        return $this->select('cint_capital_details.*, capital_master.cp_name')
                   ->join('capital_master', 'capital_master.cp_id = cint_capital_details.cp_id')
                   ->where($conditions)
                   ->findAll();
    }

    public function getWithCapitalInfoByMrId($mrId = null)
{
    return $this->select('cint_capital_details.*, capital_master.cp_name')
                ->join('capital_master', 'capital_master.cp_id = cint_capital_details.cp_id')
                ->where('cint_capital_details.mr_id', $mrId)
                ->findAll();
}

public function getWithCapitalInfoByClientId($clientId = null)
{
    return $this->select('cint_capital_details.*, capital_master.cp_name, capital_class_master.cp_cl_name')
                ->join('capital_master', 'capital_master.cp_id = cint_capital_details.cp_id')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->where('cint_capital_details.cm_id', $clientId)
                ->findAll();
}

public function getWithCapitalInfoByClientIdGroupByType($clientId = null)
{
    return $this->select('cint_capital_details.*, capital_master.cp_name, capital_class_master.cp_cl_name')
                ->join('capital_master', 'capital_master.cp_id = cint_capital_details.cp_id')
                ->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id')
                ->where('cint_capital_details.cm_id', $clientId)
                ->groupBy('cint_capital_details.cp_id')
                ->findAll();
}

    public function getClientCapitalByMrId($mrId)
    {
        return $this->where('mr_id', $mrId)->findAll();
    }

}