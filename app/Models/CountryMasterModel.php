<?php

namespace App\Models;

use CodeIgniter\Model;

class CountryMasterModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table           = 'country_master';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['iso', 'name', 'nicename', 'iso3', 'numcode', 'phonecode'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField   = '';
    protected $updatedField   = '';
    protected $deletedField   = '';

    // Validation
    protected $validationRules      = [
        'iso'       => 'required|max_length[2]',
        'name'      => 'required|max_length[80]',
        'nicename'  => 'required|max_length[80]',
        'iso3'      => 'max_length[3]',
        'numcode'   => 'permit_empty|numeric',
        'phonecode' => 'required|numeric'
    ];
    protected $validationMessages   = [
        'iso' => [
            'required' => 'The ISO code is required.',
            'max_length' => 'ISO code must be exactly 2 characters.'
        ],
        'name' => [
            'required' => 'The country name is required.',
            'max_length' => 'Country name cannot exceed 80 characters.'
        ],
        // Add more custom messages as needed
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