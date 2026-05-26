<?php namespace App\Models;

use CodeIgniter\Model;

class FilesDocumentsModel extends Model
{
    protected $table = 'files_documents_doc';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'refference_id',
        'original_name',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
        'created_at'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    /**
     * Get files by reference ID
     */
    public function getByReference($reference_id)
    {
        return $this->where('refference_id', $reference_id)->findAll();
    }

    /**
     * Delete files by reference ID and remove physical files
     */
    public function deleteByReference($reference_id)
    {
        $files = $this->getByReference($reference_id);
        $deletedFiles = 0;
        
        foreach ($files as $file) {
            if ($this->deleteFile($file['id'])) {
                $deletedFiles++;
            }
        }
        
        return $deletedFiles;
    }

    /**
     * Delete single file record and physical file
     */
    public function deleteFile($file_id)
    {
        $file = $this->find($file_id);
        if (!$file) return false;
        
        // Delete physical file
        $filePath = WRITEPATH . 'uploads/' . $file['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Delete database record
        return $this->delete($file_id);
    }

    /**
     * Add new file record with validation
     */
    public function addFile(array $fileData)
    {
        // Basic validation
        if (empty($fileData['file_path']) || empty($fileData['original_name'])) {
            throw new \RuntimeException('Invalid file data provided');
        }
        
        return $this->insert($fileData);
    }
}