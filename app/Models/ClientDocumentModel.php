<?php namespace App\Models;

use CodeIgniter\Model;

class ClientDocumentModel extends Model
{
    protected $table = 'ekm_client_document_details';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'cm_id',
        'mr_id',
        'document_date',
        'department',
        'section',
        'document_name',
        'comments',
        'file_path'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $useSoftDeletes = true;
    
    protected $validationRules = [
        'cm_id' => 'required|numeric',
        'mr_id' => 'required|numeric',
        'document_date' => 'required|valid_date',
        'department' => 'required|max_length[100]',
        'section' => 'required|in_list[Creation.Modification,Satisfaction]',
        'document_name' => 'required|max_length[255]',
        'comments' => 'permit_empty|max_length[500]',
        'file_path' => 'permit_empty|max_length[255]'
    ];
    
    protected $validationMessages = [
        'section' => [
            'in_list' => 'Section must be either Creation.Modification or Satisfaction'
        ]
    ];
    
    protected $skipValidation = false;
    
    /**
     * Get documents by client ID
     */
    public function getClientDocuments($clientId, $limit = null, $offset = null)
    {
        $builder = $this->builder();
        $builder->where('cm_id', $clientId);
        $builder->orderBy('document_date', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->get()->getResultArray();
    }

    public function getClientDocumentDataByMrId($usrMrId = null)
    {
        $builder = $this->builder();
        if ($usrMrId !== null) {
            $builder->where('mr_id', $usrMrId);
        }
        $builder->orderBy('id', 'DESC');       
        return $builder->get()->getResultArray();
    }
    
    /**
     * Count documents for a client
     */
    public function countClientDocuments($clientId)
    {
        return $this->where('cm_id', $clientId)
                   ->countAllResults();
    }
    
    /**
     * Search documents with filters
     */
    public function searchDocuments($clientId, $filters = [], $limit = null, $offset = null)
    {
        $builder = $this->builder();
        $builder->where('cm_id', $clientId);
        
        if (!empty($filters['department'])) {
            $builder->like('department', $filters['department']);
        }
        
        if (!empty($filters['section'])) {
            $builder->where('section', $filters['section']);
        }
        
        if (!empty($filters['document_name'])) {
            $builder->like('document_name', $filters['document_name']);
        }
        
        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            $builder->where('document_date >=', $filters['date_from'])
                   ->where('document_date <=', $filters['date_to']);
        }
        
        $builder->orderBy('document_date', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->get()->getResultArray();
    }
}