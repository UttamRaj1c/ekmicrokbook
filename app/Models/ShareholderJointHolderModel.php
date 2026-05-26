<?php namespace App\Models;

use CodeIgniter\Model;

class ShareholderJointHolderModel extends Model
{
    protected $table = 'ekm_shareholder_joint_holder_details';
    protected $primaryKey = 'sjh_id';
    protected $allowedFields = ['sjh_name', 'sjh_father_name',  'sjh_spouse_name', 'sjh_nominee_name',  'sjh_relationship',  'sjh_percentage', 'created_by', 'created_at'];
    protected $useTimestamps = false;
    
    protected $validationRules = [
        'sjh_name' => 'required|max_length[100]',
        'sjh_father_name' => 'required|max_length[100]'
    ];
    
    protected $validationMessages = [
        'sjh_name' => [
            'required' => 'Joint holder name is required',
            'max_length' => 'Name cannot exceed 100 characters'
        ],
        'sjh_father_name' => [
            'required' => 'Father/Spouse name is required',
            'max_length' => 'Name cannot exceed 100 characters'
        ]
    ];
}