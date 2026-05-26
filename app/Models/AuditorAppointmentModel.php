<?php namespace App\Models;

use CodeIgniter\Model;

class AuditorAppointmentModel extends Model
{
    protected $table = 'ekm_auditor_qk_bm';
    protected $primaryKey = 'ekm_auditor_qk_bm';
    protected $allowedFields = [
        'cm_id',
        'am_id',
        'am_px_id',
        'mr_id',
        'eau_qk_id',
        'eau_firm_name',
        'adj_date_of_app',
        'eau_auth',
        'eau_app_type',
        'eau_app_for',
        'eau_from',
        'eau_to',
        'eau_challan_doc_path',
        'eau_doc_path',
        'created_at',
        'updated_at'
    ];
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = false; // We manually handle timestamps

    protected $validationRules = [
        'cm_id' => 'required|numeric',
        'am_id' => 'required|numeric',
        'am_px_id' => 'required|numeric',
        'eau_qk_id' => 'required|max_length[500]',
        'adj_date_of_app' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'cm_id' => [
            'required' => 'Client selection is required.',
            'numeric' => 'Invalid auditor selection.'
        ],
        'am_id' => [
            'required' => 'Auditor selection is required.',
            'numeric' => 'Invalid auditor selection.'
        ],
        'am_px_id' => [
            'required' => 'Auditor Owner selection is required.',
            'numeric' => 'Invalid auditor owner selection.'
        ],
        'eau_qk_id' => [
            'required' => 'Auditor name is required.',
            'max_length' => 'Auditor name cannot exceed 500 characters.'
        ],
        'adj_date_of_app' => [
            'required' => 'Date of appointment is required.',
            'valid_date' => 'Please provide a valid date.'
        ]
    ];

    public function getAuditorAppinmentsByMrId($mrId)
    {
        return $this->where('mr_id', $mrId)->findAll();
    }

    public function getAuditorAppinmentsByClientId($clintId)        
    {
        return $this->where('cm_id', $clintId)->findAll();
    }

    public function getAuditorAppinmentsByMrIdAndClientId($mrId, $clintId)
    {
        return $this->where('mr_id', $mrId)
                    ->where('cm_id', $clintId)
                    ->findAll();
    }
}
