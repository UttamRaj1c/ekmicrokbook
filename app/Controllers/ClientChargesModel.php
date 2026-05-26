<?php
namespace App\Models;

use CodeIgniter\Model;

class ClientChargesModel extends Model
{
    protected $table = 'ekm_client_charges_details';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'mr_id', 'cm_id', 'charge_id', 'last_action', 'bank', 'amount', 
        'date_creation', 'date_satisfaction', 'security', 'comments', 
        'file_name', 'created_at'
    ];

    public function getClientChargesDataByMrId($usrMrId = null)
    {
        $builder = $this->builder();
        if ($usrMrId !== null) {
            $builder->where('mr_id', $usrMrId);
        }
        $builder->orderBy('id', 'DESC');       
        return $builder->get()->getResultArray();
    }

    public function getChargesByClientId($cm_id = null)
    {
        $builder = $this->builder();
        if ($cm_id !== null) {
            $builder->where('cm_id', $cm_id);
        }
        $builder->orderBy('id', 'DESC');       
        return $builder->get()->getResultArray();
    }

}



?>