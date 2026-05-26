<?php

namespace App\Models;
use CodeIgniter\Model;

class ClientsDocumentModel extends Model
{
    protected $table = 'ekm_client_documents';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cm_id',
        'document_date',
        'department',
        'section',
        'document_name',
        'comments',
        'created_by',
        'created_at'
    ];


    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = ''; // Disable updated_at handling

    public function getDocumentsByClient($clientId)
    {
        return $this->where('cm_id', $clientId)
            ->orderBy('document_date', 'DESC')
            ->findAll();
    }

    public function deleteDocument($id)
    {
        return $this->delete($id);
    }
}
