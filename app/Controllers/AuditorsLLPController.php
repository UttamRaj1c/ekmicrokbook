<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\AuditorMasterModel;
use App\Models\AuditorsLLP;

class AuditorsLLPController extends BaseController
{
    public function index()
    {
        //
    }



      public function auditorsLLP()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $auditorMasterModel = new AuditorMasterModel();
    $audModel = new AuditorsLLP();
    
    
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $auditorMasterData = $auditorMasterModel->findAll();
    $audData = $audModel->where('cm_id',$clientId)->findAll();
    
   
    return view('AuditorsLLP/auditorsLLP',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'auditorMasterData' =>$auditorMasterData,
            'audData'          => $audData
           
        ]
    );
}



 public function saveAuditors()
{
   $session = session();
    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $data = [
        'am_id'                    => $this->request->getPost('amId'),
        'llp_date_of_app'         => $this->request->getPost('dtOfApp'),
        'aud_name'               => $this->request->getPost('name'),
        'aud_fm'                 => $this->request->getPost('firm'),
        'cm_id'                  => $clientId,
        'mr_id'                  => $mrId
       
    ];

  

    if (empty($data['am_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new AuditorsLLP();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Auditors LLP created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Auditors LLP.',
            'errors'  => $model->errors(),
        ]);
    }
}


public function deleteAuditors()
{
    $id = $this->request->getPost('audId');

    $model = new AuditorsLLP(); 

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


public function editAuditors($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $auditorMasterModel = new AuditorMasterModel();
    $audModel = new AuditorsLLP();
    
    
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $auditorMasterData = $auditorMasterModel->findAll();
    $audData = $audModel->find($id);
    
    return view('AuditorsLLP/auditorsEditLLP',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'auditorMasterData' =>$auditorMasterData,
            'audData'          => $audData
           
        ]
    );
}

public function updateAuditors()
{
   
   $id = $this->request->getPost('audId');

    $data = [
        'am_id'                    => $this->request->getPost('amId'),
        'llp_date_of_app'         => $this->request->getPost('dtOfApp'),
        'aud_name'               => $this->request->getPost('name'),
        'aud_fm'                 => $this->request->getPost('firm')
       
    ];

  

    if (empty($data['am_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new AuditorsLLP();

    if ($model->update($id,$data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Auditors LLP Updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Auditors LLP.',
            'errors'  => $model->errors(),
        ]);
    }
}






}
