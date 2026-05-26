<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UploadfilesController extends BaseController
{
    public function upload_files()
{
    helper(['form', 'filesystem']);
    $db = \Config\Database::connect();

    $uploaded = [];
    $errors = [];

    $doc_type   = $this->request->getPost('doc_type');   
    $related_id = $this->request->getPost('related_id'); 
    $user_id    = $this->request->getPost('uploaded_by') ?? null;

    $uploadPath = FCPATH . 'uploads/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    $count = count($_FILES['files']['name']);

    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name'     => $_FILES['files']['name'][$i],
            'type'     => $_FILES['files']['type'][$i],
            'tmp_name' => $_FILES['files']['tmp_name'][$i],
            'error'    => $_FILES['files']['error'][$i],
            'size'     => $_FILES['files']['size'][$i]
        ];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
            $destination = $uploadPath . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploaded[] = $newFileName;

                $db->table('upload_documents')->insert([
                    'doc_type'    => $doc_type,
                    'doc_path'    => 'uploads/' . $newFileName,
                    'related_id'  => $related_id,
                    'upload_date' => date('Y-m-d'),
                    'uploaded_by' => $user_id,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s')
                ]);
            } else {
                $errors[] = "Could not move file: {$file['name']}";
            }
        } else {
            $errors[] = "Upload failed: {$file['name']}";
        }
    }

    if (!empty($uploaded)) {
        return $this->response->setJSON([
            'status' => 'success',
            'files' => $uploaded
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => implode(', ', $errors)
        ]);
    }
}


 public function upload_files_documents()
{
    helper(['form', 'filesystem']);
    $db = \Config\Database::connect();

    $uploaded = [];
    $errors = [];

    $session = session();
    $mrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $doc_type   = $this->request->getPost('doc_type');    
    $llp_doc_id = $this->request->getPost('llp_doc_id');  
  

    $uploadPath = FCPATH . 'uploads/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    $count = count($_FILES['files']['name']);

    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name'     => $_FILES['files']['name'][$i],
            'type'     => $_FILES['files']['type'][$i],
            'tmp_name' => $_FILES['files']['tmp_name'][$i],
            'error'    => $_FILES['files']['error'][$i],
            'size'     => $_FILES['files']['size'][$i]
        ];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $newFileName = $file['name'];
            $destination = $uploadPath . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploaded[] = $newFileName;

                $db->table('ekm_documents_llp_doc')->insert([
                    'doc_type'    => $doc_type,
                    'doc_path'    => 'uploads/' . $newFileName,
                    'related_id'  => $clientId,
                    'upload_date' => date('Y-m-d'),
                    'uploaded_by' => $mrId,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                    'llp_doc_id'  => $llp_doc_id
                ]);
            } else {
                $errors[] = "Could not move file: {$file['name']}";
            }
        } else {
            $errors[] = "Upload failed: {$file['name']}";
        }
    }

    if (!empty($uploaded)) {
        return $this->response->setJSON([
            'status' => 'success',
            'files' => $uploaded
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => implode(', ', $errors)
        ]);
    }
}


public function get_uploaded_files_llp_documents()
{
    helper(['form', 'filesystem']);
    $db = \Config\Database::connect();

    $llpId = $this->request->getGet('llp_doc_id');

    if (!$llpId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'LLP ID is required.'
        ]);
    }

    // Query based on your actual column names
    $builder = $db->table('ekm_documents_llp_doc');
    $builder->select('llp_d_id, doc_path'); 
    $builder->where('llp_doc_id', $llpId);

    $query = $builder->get();
    $results = $query->getResultArray();

    if (empty($results)) {
        return $this->response->setJSON([
            'status' => 'success',
            'files' => [],
            'message' => 'No files found for this LLP ID.'
        ]);
    }

    $baseUrl = base_url('uploads/');

    $files = [];
    foreach ($results as $row) {
        $fileName = basename($row['doc_path']); 
        $files[] = [
            'id' => $row['llp_d_id'],
            'name' => $fileName,
            'url' => $baseUrl . '/' . $fileName,
            'size' => file_exists(WRITEPATH . 'uploads/' . $fileName) 
                      ? filesize(WRITEPATH . 'uploads/' . $fileName)
                      : 0
        ];
    }

    return $this->response->setJSON([
        'status' => 'success',
        'files' => $files
    ]);
}



public function delete_uploaded_llp_document()
{
    helper(['filesystem']);
    $db = \Config\Database::connect();

    $data = $this->request->getJSON(true); 
    $fileId = $data['id'] ?? null;

    if (!$fileId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'File ID is required.'
        ])->setStatusCode(400);
    }
   
    
    $fileRow = $db->table('ekm_documents_llp_doc')
        ->where('llp_d_id', $fileId)
        ->get()
        ->getRowArray();

    if (!$fileRow) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'File not found.'
        ])->setStatusCode(404);
    }

   
    $filePath = FCPATH . $fileRow['doc_path'];



    
    if (file_exists($filePath)) {
        if (!unlink($filePath)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete file from server.'
            ])->setStatusCode(500);
        }
    }

     

    // Delete from DB
    $deleted = $db->table('ekm_documents_llp_doc')
        ->where('llp_d_id', $fileId)
        ->delete();

    if (!$deleted) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to delete database record.'
        ])->setStatusCode(500);
    }

    return $this->response->setJSON([
        'status' => 'success',
        'message' => 'File deleted successfully.'
    ]);
}





public function upload_files_aud_challans()
{
    helper(['form', 'filesystem']);
    $db = \Config\Database::connect();

    $uploaded = [];
    $errors = [];

    $session = session();
    $mrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $doc_type   = $this->request->getPost('doc_type');    
    $audId = $this->request->getPost('aud_id');  

    $uploadPath = FCPATH . 'uploads/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    $count = count($_FILES['files']['name']);

    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name'     => $_FILES['files']['name'][$i],
            'type'     => $_FILES['files']['type'][$i],
            'tmp_name' => $_FILES['files']['tmp_name'][$i],
            'error'    => $_FILES['files']['error'][$i],
            'size'     => $_FILES['files']['size'][$i]
        ];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $newFileName =  $file['name'];
            $destination = $uploadPath . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploaded[] = $newFileName;

                $db->table('ekm_aud_llp_challan_doc')->insert([
                    'doc_type'    => $doc_type,
                    'doc_path'    => 'uploads/' . $newFileName,
                    'related_id'  => $clientId,
                    'upload_date' => date('Y-m-d'),
                    'uploaded_by' => $mrId,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                    'llp_aud_id'  => $audId
                ]);
            } else {
                $errors[] = "Could not move file: {$file['name']}";
            }
        } else {
            $errors[] = "Upload failed: {$file['name']}";
        }
    }

    if (!empty($uploaded)) {
        return $this->response->setJSON([
            'status' => 'success',
            'files' => $uploaded
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => implode(', ', $errors)
        ]);
    }
}

public function get_uploaded_files_aud()
{
    helper(['form', 'filesystem']);
    $db = \Config\Database::connect();

    $id = $this->request->getGet('aud_id');

    if (!$id) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => ' ID is required.'
        ]);
    }

    
    $builder = $db->table('ekm_aud_llp_challan_doc');
    $builder->select('aud_doc_c_id, doc_path'); 
    $builder->where('llp_aud_id', $id);

    $query = $builder->get();
    $results = $query->getResultArray();

    if (empty($results)) {
        return $this->response->setJSON([
            'status' => 'success',
            'files' => [],
            'message' => 'No files found for this LLP ID.'
        ]);
    }

    $baseUrl = base_url('uploads/');

    $files = [];
    foreach ($results as $row) {
        $fileName = basename($row['doc_path']); 
        $files[] = [
            'id' => $row['aud_doc_c_id'],
            'name' => $fileName,
            'url' => $baseUrl . '/' . $fileName,
            'size' => file_exists(WRITEPATH . 'uploads/' . $fileName) 
                      ? filesize(WRITEPATH . 'uploads/' . $fileName)
                      : 0
        ];
    }

    return $this->response->setJSON([
        'status' => 'success',
        'files' => $files
    ]);
}


public function delete_uploaded_aud()
{
    helper(['filesystem']);
    $db = \Config\Database::connect();

    $data = $this->request->getJSON(true); 
    $fileId = $data['id'] ?? null;

    if (!$fileId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'File ID is required.'
        ])->setStatusCode(400);
    }
   
    
    $fileRow = $db->table('ekm_aud_llp_challan_doc')
        ->where('aud_doc_c_id', $fileId)
        ->get()
        ->getRowArray();

    if (!$fileRow) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'File not found.'
        ])->setStatusCode(404);
    }

   
    $filePath = FCPATH . $fileRow['doc_path'];



    
    if (file_exists($filePath)) {
        if (!unlink($filePath)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete file from server.'
            ])->setStatusCode(500);
        }
    }

     

    // Delete from DB
    $deleted = $db->table('ekm_aud_llp_challan_doc')
        ->where('aud_doc_c_id', $fileId)
        ->delete();

    if (!$deleted) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to delete database record.'
        ])->setStatusCode(500);
    }

    return $this->response->setJSON([
        'status' => 'success',
        'message' => 'File deleted successfully.'
    ]);
}







}
