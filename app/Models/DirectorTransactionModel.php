<?php

namespace App\Models;

use CodeIgniter\Model;

class DirectorTransactionModel extends Model
{
    protected $table            = 'ekm_director_qk_txn';
    protected $primaryKey       = 'ekm_d_txn_id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'dm_id',
        'mr_id',
        'dm_app_date',
        'dm_des_id',
        'dm_cat_id',
        'dm_Capacity',
        'dm_chairman',
        'dm_type_of_office',
        'dm_type_of_event',
        'dm_reason',
        'dm_date_upto',
        'dm_Period',
        'dm_doc_path',
        'created_at',
        'updated_at',
        'cm_id',
        'dm_whether_kmp',
        'dm_meeting_id'
    ];

    protected $useTimestamps = false; // Set to true if you're using automatic created_at/updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = true;

    public function getDirectorTrxByMrIdWithoutMeeting($mrId)
    {
        return $this->select('ekm_director_qk_txn.*, ekm_director_master.dm_name, ekm_director_master.dm_din, ekm_director_master.dm_email')
        ->join('ekm_director_master', 'ekm_director_master.dm_id = ekm_director_qk_txn.dm_id', 'left')
        ->where('ekm_director_qk_txn.mr_id', $mrId)
        ->groupStart()
        ->where('ekm_director_qk_txn.dm_meeting_id', 0)
        ->orWhere('ekm_director_qk_txn.dm_meeting_id', null)
        ->groupEnd()
        ->orderBy('ekm_director_qk_txn.ekm_d_txn_id', 'DESC')
        ->findAll();
    }

  public function getDirectorTransactionByClientId($cm_id, $mrId) 
{
    return $this->select('
            ekm_director_qk_txn.*, 
            ekm_director_master.dm_name, 
            ekm_director_master.dm_nick_name,
            ekm_director_master.dm_din, 
            ekm_director_master.dm_dob, 
            ekm_director_master.dm_pan, 
            ekm_director_master.dm_contact_no, 
            ekm_director_master.dm_email
        ')
        ->join('ekm_director_master', 'ekm_director_master.dm_id = ekm_director_qk_txn.dm_id', 'left')
        ->where('ekm_director_qk_txn.cm_id', $cm_id)     
        ->where('ekm_director_qk_txn.mr_id', $mrId)       
        ->orderBy('ekm_director_qk_txn.ekm_d_txn_id', 'DESC')
        ->findAll();
}






}
