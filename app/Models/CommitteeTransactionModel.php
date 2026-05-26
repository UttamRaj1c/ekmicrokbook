<?php

namespace App\Models;

use CodeIgniter\Model;

class CommitteeTransactionModel extends Model
{
    protected $table            = 'committee_transaction';
    protected $primaryKey       = 'id';

    protected $allowedFields    = [
        'cm_id',
        'mr_id',
        'narration_event',
        'board_meeting_date',
        'committee_name',
        'nature_change',
        'effective_date',
        'director_name',
        'designation',
        'financially_literate',
        'document_paths',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $validationRules      = [
        'narration_event'       => 'required|string',
        'board_meeting_date'    => 'required|valid_date'
    ];

    protected $validationMessages   = [
        'narration_event' => [
            'required' => 'Narration of event is required.'
        ],
        'board_meeting_date' => [
            'required' => 'Board meeting date is required.',
            'valid_date' => 'Please provide a valid date.'
        ]
    ];

    protected $skipValidation       = false;
}
