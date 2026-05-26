<?php

namespace App\Models;

use CodeIgniter\Model;

class DirectorMeetingModel extends Model
{
    protected $table            = 'ekm_director_metting';
    protected $primaryKey       = 'ekm_dm_id';

    protected $allowedFields    = [
        'mr_id',
        'board_date',
        'egm_date',
        'agm_date',
        'director_count',
        'ekm_count',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps    = false; 

    protected $returnType       = 'array';
}
