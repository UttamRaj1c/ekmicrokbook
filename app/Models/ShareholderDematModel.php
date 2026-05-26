<?php namespace App\Models;

use CodeIgniter\Model;

class ShareholderDematModel extends Model
{
    protected $table = 'ekm_shareholder_deemat_details';
    protected $primaryKey = 'sdd_id';
    protected $allowedFields = ['shm_id', 'sdd_type', 'sdd_value', 'created_at'];
    protected $useTimestamps = false;
}