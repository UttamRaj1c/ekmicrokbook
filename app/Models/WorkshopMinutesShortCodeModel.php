<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesShortCodeModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'workshop_minutes_short_code';
    protected $primaryKey       = 'sc_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['sc_caption', 'sc_field_type', 'sc_code', 'sc_methodology', 'sc_remark'];

    // Validation
    protected $validationRules      = [
        'sc_caption'      => 'required|max_length[255]',
        'sc_code'         => 'required|max_length[100]|regex_match[/^\[[a-z_]+\]$/]',
        'sc_methodology'  => 'required|in_list[single value single select,single value multiple select,multiple value multiple select]',
        'sc_remark'       => 'permit_empty|max_length[500]'
    ];
    protected $validationMessages   = [
        'sc_code' => [
            'regex_match' => 'Short code must be in format [code_name] with lowercase letters and underscores only'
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

    public function getShortCodeOptions()
{
    $codes = $this->findAll();
    $options = [];
    
    foreach ($codes as $code) {
        $options[$code['sc_code']] = $code['sc_caption'];
    }
    
    return $options;
}

    public function getMethodologyTypes()
    {
        return [
            'single value single select' => 'Single Value - Single Select',
            'single value multiple select' => 'Single Value - Multiple Select',
            'multiple value multiple select' => 'Multiple Value - Multiple Select'
        ];
    }
}