<?php namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;
use CodeIgniter\Database\ConnectionInterface;

class FileUploaderController extends Controller
{
    protected $db;
    
    public function __construct()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }
        
        $this->db = \Config\Database::connect();
    }

    public function upload()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        try {
            // Validate request
            if (!$this->request->isAJAX() || !$this->request->is('post')) {
                throw new \RuntimeException('Invalid request method', 405);
            }

            $tableName = $this->request->getPost('tableName');
            $referenceId = $this->request->getPost('referenceId') ?? 0;

            // Validate table name
            $allowedTables = ['files_director_din', 'files_director_pan', 'files_director_aadhar', 'files_director_passport', 'files_director_photo', 'files_director_poi', 'files_director_doc', 'files_auditor_doc', 'files_auditor_challange_doc', 'files_shareholder_pan', 'files_shareholder_passport', 'files_shareholder_aadhar', 'files_shareholder_photo', 'files_shareholder_signature', 'files_documents_doc']; 
            if (!in_array($tableName, $allowedTables)) {
                throw new \RuntimeException('Invalid table specified', 400);
            }

            // Get uploaded files
            $files = $this->request->getFiles();
            if (empty($files['files'])) {
                throw new \RuntimeException('No files were uploaded', 400);
            }

            $uploadPath = WRITEPATH . 'uploads/documents/';
            
            // Create directory if not exists
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $uploadedFiles = [];
            foreach ($files['files'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);

                    $data = [
                        'refference_id' => $referenceId,
                        'original_name' => $file->getClientName(),
                        'file_name' => $newName,
                        'file_path' => 'uploads/documents/' . $newName,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => session()->get('usr_mr_id') ?? 0,
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    // Insert directly into the table
                    $this->db->table($tableName)->insert($data);
                    $insertId = $this->db->insertID();
                    
                    if (!$insertId) {
                        throw new \RuntimeException('Failed to save file to database', 500);
                    }

                    $uploadedFiles[] = [
                        'original_name' => $file->getClientName(),
                        'saved_name' => $newName,
                        'id' => $insertId
                    ];
                }
            }

            if (empty($uploadedFiles)) {
                throw new \RuntimeException('No valid files were processed', 400);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Files uploaded successfully',
                'files' => $uploadedFiles,
                'table' => $tableName
            ]);

        } catch (\RuntimeException $e) {
            log_message('error', 'File upload error: ' . $e->getMessage());
            return $this->response
                ->setJSON([
                    'success' => false,
                    'message' => $e->getMessage()
                ])
                ->setStatusCode($e->getCode() ?: 500);
        } catch (\Exception $e) {
            log_message('error', 'Unexpected error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            return $this->response
                ->setJSON([
                    'success' => false,
                    'message' => 'An unexpected error occurred: ' . $e->getMessage()
                ])
                ->setStatusCode(500);
        }
    }
    
    /**
     * Get records from the specified table by reference ID
     */
    public function getFilesByReference($tableName, $referenceId)
    {
        // Validate table name
        $allowedTables = ['files_director_din', 'files_director_pan', 'files_director_aadhar', 'files_director_passport', 'files_director_photo', 'files_director_poi', 'files_director_doc', 'files_auditor_doc', 'files_auditor_challange_doc', 'files_shareholder_pan', 'files_shareholder_passport', 'files_shareholder_aadhar', 'files_shareholder_photo', 'files_shareholder_signature', 'files_documents_doc'];  
        if (!in_array($tableName, $allowedTables)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid table specified'
            ])->setStatusCode(400);
        }
        
        $files = $this->db->table($tableName)
            ->where('refference_id', $referenceId)
            ->get()
            ->getResultArray();
            
        return $this->response->setJSON([
            'success' => true,
            'files' => $files
        ]);
    }
    
    /**
     * Delete file record by ID
     */
    public function deleteFile()
{
    // Get POST data
    $fileId = $this->request->getPost('file_id');
    $tableName = $this->request->getPost('current_doc_file_table_name');
    $csrfToken = $this->request->getPost('csrf_token'); // CSRF token if applicable
    
    log_message('error', "Received file_id: $fileId, tableName: $tableName, csrf_token: $csrfToken");

    // Optional: CSRF Token Check (if you're using CSRF protection)
    if ($csrfToken !== csrf_hash()) {
        log_message('error', 'CSRF token mismatch');
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid CSRF token'
        ])->setStatusCode(403);
    }

    // Validate inputs
    if (empty($fileId) || empty($tableName)) {
        log_message('error', 'Missing required parameters: fileId or tableName');
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Missing required parameters'
        ])->setStatusCode(400);
    }

    // Example: Validate table name
    $allowedTables = [
        'files_director_din', 
        'files_director_pan', 
        'files_director_aadhar',
        'files_director_passport',
        'files_director_photo',
        'files_director_poi',
        'files_director_doc',
        'files_auditor_doc',
        'files_auditor_challange_doc',
        'files_shareholder_pan',
        'files_shareholder_passport',
        'files_shareholder_aadhar',
        'files_shareholder_photo',
        'files_shareholder_signature',
        'files_documents_doc'
    ];

    if (!in_array($tableName, $allowedTables)) {
        log_message('error', 'Invalid table specified: ' . $tableName);
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid table name'
        ])->setStatusCode(400);
    }

    try {
        // Attempt to delete the file from the database and file system
        $fileInfo = $this->db->table($tableName)->where('id', $fileId)->get()->getRowArray();

        if (!$fileInfo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File not found'
            ])->setStatusCode(404);
        }

        // Delete the record from the database
        $this->db->table($tableName)->where('id', $fileId)->delete();

        // Delete the physical file from the file system
        $filePath = WRITEPATH . $fileInfo['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Respond with success
        return $this->response->setJSON([
            'success' => true,
            'message' => 'File deleted successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'File deletion error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ])->setStatusCode(500);
    }
}


public function getAttachments()
{
    try {


        return $this->response->setJSON([
            'success' => false,
            'message' => 'An unexpected error occurred'
        ])->setStatusCode(500);
        // Get request parameters
        $referenceId = $this->request->getPost('referenceId') ?? 0;
        $tableName = $this->request->getPost('tableName');
        $userId = session()->get('usr_mr_id') ?? 0;
        
             
        // Query builder
        $query = $this->db->table($tableName)
                          ->where('refference_id', $referenceId);
        
        // Add optional filters if provided
        if ($userId) {
            $query->where('uploaded_by', $userId);
        }
        
        
        // Get results
        $files = $query->get()->getResultArray();
        
        // Add file URL for each record
        foreach ($files as &$file) {
            $file['file_url'] = base_url($file['file_path']);
        }
    
        return $this->response->setJSON([
            'success' => true,
            'files' => $files,
            'count' => count($files)
        ]);
        
    } catch (\RuntimeException $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => $e->getMessage()
        ])->setStatusCode($e->getCode() ?: 500);
    } catch (\Exception $e) {
        log_message('error', 'Error getting attachments: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'An unexpected error occurred'
        ])->setStatusCode(500);
    }
}


public function delete($id)
{
    $userId = session()->get('usr_mr_id');
    if (!$userId) {
        return $this->response
            ->setJSON(['success' => false, 'message' => 'Session expired'])
            ->setStatusCode(401);
    }

    $model = new \App\Models\DocumentModel();
    
    try {
        // First, find the file
        $file = $model->where('id', $id)
                      ->where('uploaded_by', $userId)
                      ->first();

        if (!$file) {
            throw new \RuntimeException('File not found or access denied', 404);
        }

        // Delete from database
        if (!$model->delete($id)) {
            throw new \RuntimeException('Failed to delete file record', 500);
        }

        // Now delete the actual file from disk
        $uploadPath = WRITEPATH . 'uploads/documents/';
        $filePath = $uploadPath . $file['file_name'];

        if (is_file($filePath)) {
            unlink($filePath);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'File deleted successfully'
        ]);

    } catch (\Exception $e) {
        return $this->response
            ->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])
            ->setStatusCode($e->getCode() ?: 500);
    }
}

    public function serve($filename)
{
    $filePath = WRITEPATH . 'uploads/documents/' . $filename;
    
    if (!file_exists($filePath)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Get the mime type
    $mime = mime_content_type($filePath);
    
    // Set appropriate headers
    $this->response->setHeader('Content-Type', $mime);
    $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filePath) . '"');
    
    // Output the file
    return $this->response->setBody(file_get_contents($filePath));
}


}