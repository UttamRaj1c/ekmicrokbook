<?php
namespace App\Models;

use CodeIgniter\Model;

class DirectorAddressModel extends Model
{
    protected $table = 'ekm_director_address';
    protected $primaryKey = 'da_id';
    protected $allowedFields = [
        'dm_id', 'da_add_type', 'da_add_1', 'da_add_2', 'da_add_3',
        'da_state', 'da_pin_code', 'da_active_date', 'da_set_add_type',
        'created_at', 'updated_at'
    ];
}

?>