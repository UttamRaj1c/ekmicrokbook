<?php

namespace App\Models;

use CodeIgniter\Model;

class DirectorMaster extends Model
{
    protected $table            = 'ekm_director_master';
    protected $primaryKey       = 'dm_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cm_id', 'dm_name', 'dm_nick_name', 'dm_din', 'dm_dob', 'dm_pan',
        'dm_country_code', 'dm_contact_no', 'dm_email', 'dm_aadhar_card', 'dm_passport_no',
        'dm_resedential_status', 'dm_nationality', 'dm_POI', 'dm_language',
        'dm_hy_edu', 'dm_occu', 'dm_father_name', 'dm_mother_name',
        'dm_spouse_name', 'dm_plc_of_birth', 'dm_photo_path','dm_pr_add1','dm_pr_add2','dm_pr_add3','dm_pr_state','dm_pr_pin', 'mr_id', 'dm_din_doc', 'dm_pan_doc', 'dm_aadhar_doc', 'dm_passport_doc', 'dm_poi_doc','dm_kyc','dm_dl','dm_voter_card','dm_boarding','dm_gender','dm_status_dsc','dm_boarding_name'
    ];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;


    // Validation
    protected $validationRules = [
        'dm_nick_name'   => 'required',
        'dm_name'        => 'required',
        'dm_din'         => 'required',
        'dm_dob'         => 'required',
        'dm_pan'         => 'required',
        'dm_contact_no'  => 'required',
        'dm_email'       => 'required|valid_email',
        'dm_photo_path'          => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]',
    ];

    protected $validationMessages = [
        'dm_nick_name'  => ['required' => 'The Nick Name is required.'],
        'dm_name'  => ['required' => 'The Name is required.'],
        'dm_din'  => ['required' => 'The DIN is required.'],
        'dm_dob'  => ['required' => 'The Date of Birth is required.'],
        'dm_pan'  => ['required' => 'The PAN is required.'],
        'dm_contact_no'  => ['required' => 'The Contact Number is required.'],
        'dm_email'  => [
            'required'    => 'The Email is required.',
            'valid_email' => 'Enter a valid Email Address.',
        ],
        'dm_photo_path' => [
            'uploaded' => 'Please upload a photo.',
            'max_size' => 'The photo size should not exceed 2MB.',
            'is_image' => 'Only image files are allowed.',
        ],
    ];

    protected $skipValidation = true;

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

    public function getDirectorByClientId($cm_id)
    {
        return $this->where('cm_id', $cm_id)->findAll();
    }

    public function getDirectorByUserId($mr_id)
    {
        return $this->where('mr_id', $mr_id)->findAll();
    }

    public function getAllDirectors()
{
    return $this->orderBy('dm_name', 'ASC')
                ->findAll();
}


}
