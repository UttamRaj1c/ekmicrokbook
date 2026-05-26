<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\DocumentsLLP;

class DocumentsPartnership extends BaseController
{
    public function index()
    {
        //
    }



     public function documents()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $docModel = new DocumentsLLP();
    
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $docData      = $docModel->where('cm_id',$clientId)->findAll();
   
    return view('DocumentsPartnership/documentsPartnership',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'docData'      => $docData
           
        ]
    );
}



public function saveDocuments()
{
   
    $session = session();
    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');
    $request = $this->request;

   $data = [
    'llp_doc_date'         => $request->getPost('date'),
    'llp_doc_department'   => $request->getPost('department'),
    'llp_doc_section'      => $request->getPost('section'),
    'llp_doc_name_of_doc'  => $request->getPost('nameOfDoc'),
    'llp_doc_comments'     => $request->getPost('comments'),
    'cm_id'                  => $clientId,
    'mr_id'                  => $mrId
];

   

    
    $documentModel = new DocumentsLLP();

    if ($documentModel->insert($data)) {

      
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Documents  created successfully.',
                


        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Documents .',
            'errors'  => $model->errors(), 
        ]);
    }
}



public function deleteDocuments()
{
    $id = $this->request->getPost('docId');

    $model = new DocumentsLLP(); 

    if ($id) {
        $deleted = $model->delete($id);

        if ($deleted) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Deleted successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Delete failed.',
            ]);
        }
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'ID not provided.',
        ]);
    }
}



public function editDocument($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

   
    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $docModel      = new DocumentsLLP();

    
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $docData      = $docModel->find($id);

    
   
    return view('DocumentsPartnership/documentsPartnershipEdit', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'docData'     => $docData
        
    ]);
}

public function updateDocuments()
{
    $request = $this->request;

    $id = $request->getPost('docId');

    $data = [
        'llp_doc_date'         => $request->getPost('date'),
        'llp_doc_department'   => $request->getPost('department'),
        'llp_doc_section'      => $request->getPost('section'),
        'llp_doc_name_of_doc'  => $request->getPost('nameOfDoc'),
        'llp_doc_comments'     => $request->getPost('comments'),
    ];

    $documentModel = new DocumentsLLP();

    if ($documentModel->update($id, $data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Documents  updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Documents .',
            'errors'  => $documentModel->errors(),
        ]);
    }
}


















}
