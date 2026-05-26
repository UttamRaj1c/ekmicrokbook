<?php
namespace App\Models;

use CodeIgniter\Model;

class CapitalClassModel extends Model
{
    protected $table = 'capital_class_master';
    protected $primaryKey = 'cp_cl_id';
    protected $allowedFields = ['cp_id', 'cm_id','cp_cl_name', 'created_by'];
    protected $returnType = 'array';

    // Get all capital records
    public function getCapitalClasses()
    {
        return $this->orderBy('cp_cl_name', 'ASC')->findAll();
    }

    // Get capitals by specific conditions if needed
    public function getCapitalClassesByCondition($conditions = [])
    {
        return $this->where($conditions)->orderBy('cp_cl_name', 'ASC')->findAll();
    }
}