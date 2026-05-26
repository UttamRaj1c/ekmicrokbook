<?php namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'files_upload';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'doc_for',
        'refference_id',
        'original_name',
        'file_name', 
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
        'created_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = ''; // Disable updated_at if not needed
    
    /**
     * Get files by user ID with ownership check
     */
    public function getUserFiles($userId)
    {
        return $this->where('uploaded_by', $userId)->findAll();
    }
    
    /**
     * Delete file with ownership verification
     */
    public function deleteFile($fileId, $userId)
    {
        $file = $this->where('id', $fileId)
                    ->where('uploaded_by', $userId)
                    ->first();
        
        if (!$file) {
            return false;
        }
        
        return $this->delete($fileId);
    }
}