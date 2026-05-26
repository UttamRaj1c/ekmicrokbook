<?php
namespace App\Models;

use CodeIgniter\Model;

class CapitalMaster extends Model
{
    protected $table = 'capital_master';
    protected $primaryKey = 'cp_id';
    protected $allowedFields = ['cm_id','cp_name', 'cp_seq'];
    protected $returnType = 'array';

    // Get all capital records
    public function getCapitals()
    {
        return $this->orderBy('cp_name', 'ASC')->findAll();
    }

    // Get capitals by specific conditions if needed
    public function getCapitalsByCondition($conditions = [])
    {
        return $this->where($conditions)->orderBy('cp_name', 'ASC')->findAll();
    }
}