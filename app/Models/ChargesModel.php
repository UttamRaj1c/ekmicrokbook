<?php
namespace App\Models;

use CodeIgniter\Model;

class ChargesModel extends Model
{
    protected $table = 'ekm_charges';
    protected $primaryKey = 'charge_id';
    protected $allowedFields = [
        'cm_id', 
        'last_action', 
        'bank', 
        'amount', 
        'dt_creation', 
        'dt_satisfaction', 
        'security', 
        'comments'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getChargesByClientId($clientId)
    {
        return $this->where('cm_id', $clientId)->findAll();
    }
}