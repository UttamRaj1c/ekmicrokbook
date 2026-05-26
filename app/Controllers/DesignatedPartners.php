<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\DesignatedPartner;
use App\Models\FileDirectorDinModel;

class DesignatedPartners extends BaseController
{
    public function index()
    {
        //
    }


     public function designatedPartners()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $dpModel = new DesignatedPartner();
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $dpData  = $dpModel->getDesignatedWithDirectors($clientId);


    return view('DesignatedPartners/designatedPartners', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'dpData'       => $dpData
        
    ]);
}


public function saveDesignated()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');
    $data = [
        'dm_id'                    => $this->request->getPost('dmId'),
        'llp_date_of_app'             => $this->request->getPost('dateOfApp'),
        'cm_id'                       => $clientId,
        'mr_id'                       => $mrId
    ];

    if (empty($data['dm_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new DesignatedPartner();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Designated Partners created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Designated Partners.',
            'errors'  => $model->errors(),
        ]);
    }
}


public function deleteDesignated()
{
    $id = $this->request->getPost('designatedId');

    $model = new DesignatedPartner(); 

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


public function editDesignated($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $dpModel  = new DesignatedPartner();

    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $dpData  = $dpModel->find($id);
     

    


    return view('DesignatedPartners/designatedPartnersEdit', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'dpData'  => $dpData
    ]);
}


public function updateDesignated()
{
   
   $id = $this->request->getPost('dpId');

    $data = [
        'dm_id'                    => $this->request->getPost('dmId'),
        'llp_date_of_app'             => $this->request->getPost('dateOfApp'),
    ];

    if (empty($data['dm_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new DesignatedPartner();

    if ($model->update($id,$data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Designated Partners updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Designated Partners.',
            'errors'  => $model->errors(),
        ]);
    }
}


public function fetchUploadedFile()
{
    try {
        $dmId = $this->request->getPost('dmId');
        $docType = $this->request->getPost('docType');

        if (empty($dmId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Client ID is required.'
            ]);
        }

        $models = new FileDirectorDinModel();

        if (!array_key_exists($docType, $models)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid document type.'
            ]);
        }

        [$model, $idField] = $models[$docType];
        $files = $model->where('refference_id', $dmId)->findAll();

        $fileList = [];

        foreach ($files as $file) {
            $fileList[] = [
                'id'   => $file[$idField],
                'name' => $file['original_name'],
                'url'  => base_url($file['file_path']),
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'files'   => $fileList,
        ]);
    } catch (\Throwable $e) {
        log_message('error', 'File fetch error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage(),
        ])->setStatusCode(500);
    }
}











}
