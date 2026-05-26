<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientMaster;
use App\Models\ClientsDocumentModel;

class DocumentsController extends BaseController
{
    protected $clientModel;
    protected $docModel;

    public function __construct()
    {
        $this->clientModel = new ClientMaster();
        $this->docModel = new ClientsDocumentModel();
    }

    public function documentsList()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $docData = $this->docModel->getDocumentsByClient($clientId);

        return view('documentMaster/documentsList', [
            'clientData' => $clientData,
            'docData' => $docData
        ]);
    }

    public function documentsSave()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'client_nick_id' => 'required|numeric',
            'document_date' => 'required|valid_date',
            'department' => 'required|max_length[100]',
            'section' => 'required|max_length[100]',
            'document_name' => 'required|max_length[255]'
        ];

        $messages = [
            'client_nick_id' => [
                'required' => 'Client selection is required',
                'numeric' => 'Invalid client selection'
            ],
            'document_date' => [
                'required' => 'Document date is required',
                'valid_date' => 'Please enter a valid date'
            ],
            'department' => [
                'required' => 'Department is required',
                'max_length' => 'Department cannot exceed 100 characters'
            ],
            'section' => [
                'required' => 'Section is required',
                'max_length' => 'Section cannot exceed 100 characters'
            ],
            'document_name' => [
                'required' => 'Document name is required',
                'max_length' => 'Document name cannot exceed 255 characters'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $session = session();

        $documentData = [
            'cm_id' => $this->request->getPost('client_nick_id'),
            'document_date' => $this->request->getPost('document_date'),
            'department' => $this->request->getPost('department'),
            'section' => $this->request->getPost('section'),
            'document_name' => $this->request->getPost('document_name'),
            'comments' => $this->request->getPost('comments'),
            'created_by' => $session->get('usr_mr_id'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        try {
            $saved = $this->docModel->insert($documentData);

            if ($saved) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Document saved successfully',
                    'insert_id' => $this->docModel->getInsertID()
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to save document'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    public function deleteDocuments()
    {
        $id = $this->request->getPost('id');

        try {
            // Initialize models
            $filesModel = new \App\Models\FilesDocumentsModel();
            $docModel = $this->docModel;

            $files = $filesModel->where('refference_id', $id)->findAll();

            // 2. Delete physical files
            foreach ($files as $file) {
                $filePath = WRITEPATH . '' . $file['file_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // 3. Delete file records from database
            $filesModel->where('refference_id', $id)->delete();

            // 4. Delete main document record
            $deleted = $docModel->delete($id);

            if ($deleted) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Document and all associated files deleted successfully',
                    'files_deleted' => count($files)
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Document record not found or already deleted',
                    'files_deleted' => count($files) // Still report if files were deleted
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Document deletion failed: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Deletion failed: ' . $e->getMessage()
            ]);
        }
    }
}
