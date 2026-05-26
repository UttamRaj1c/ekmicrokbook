<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressTypeModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'address_type_master';
    protected $primaryKey       = 'type_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array'; // or 'object' if you prefer
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['type_name'];

    // Validation
    protected $validationRules      = [
        'type_name' => 'required|max_length[100]|is_unique[address_type_master.type_name]'
    ];
    protected $validationMessages   = [
        'type_name' => [
            'required' => 'Address type name is required',
            'max_length' => 'Address type name cannot exceed 100 characters',
            'is_unique' => 'This address type already exists'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}