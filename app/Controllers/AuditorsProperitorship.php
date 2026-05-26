<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\AuditorMasterModel;
use App\Models\AuditorsLLP;

class AuditorsProperitorship extends BaseController
{
    public function index()
    {
        //
    }


   public function auditorsProperitorship()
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
    
   
    return view('AuditorsProperitorship/auditorsProperitorship',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'auditorMasterData' =>$auditorMasterData,
            'audData'          => $audData
           
        ]
    );
}


public function saveAuditorProperitorship()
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
            'message' => 'Auditors  created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Auditors .',
            'errors'  => $model->errors(),
        ]);
    }
}


public function deleteAuditorProperitorship()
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


public function editAuditorProperitorship($id)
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
    
    return view('AuditorsProperitorship/auditorsProperitorshipEdit',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'auditorMasterData' =>$auditorMasterData,
            'audData'          => $audData
           
        ]
    );
}

public function updateAuditorProperitorship()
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
            'message' => 'Auditors Updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Auditors.',
            'errors'  => $model->errors(),
        ]);
    }
}













}
