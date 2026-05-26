<?php
namespace App\Models;

use CodeIgniter\Model;

class ShareholderAddressModel extends Model
{
    protected $table = 'ekm_shareholder_address';
    protected $primaryKey = 'sa_id';
    protected $allowedFields = [
        'sm_id', 'sa_add_type', 'sa_add_1', 'sa_add_2', 'sa_add_3',
        'sa_state', 'sa_pin_code', 'sa_active_date', 'sa_set_add_type',
        'created_at', 'updated_at'
    ];
}
?>
