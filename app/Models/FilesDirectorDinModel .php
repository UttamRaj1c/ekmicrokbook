<?php namespace App\Models;

use CodeIgniter\Model;

class FilesDirectorDinModel extends Model

{
    protected $table      = 'files_director_din';
    protected $primaryKey = 'id';

    protected $returnType     = 'array';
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
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Get files by reference ID
     */
    public function getByReference($reference_id)
    {
        return $this->where('refference_id', $reference_id)->findAll();
    }

    /**
     * Get files by uploader
     */
    public function getByUploader($user_id)
    {
        return $this->where('uploaded_by', $user_id)->findAll();
    }

    /**
     * Add new file record
     */
    public function addFile(array $fileData)
    {
        return $this->insert($fileData);
    }

    /**
     * Delete files by reference ID
     */
    public function deleteByReference($reference_id)
    {
        return $this->where('refference_id', $reference_id)->delete();
    }
}