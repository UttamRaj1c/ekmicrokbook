<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\CapitalContributionModel;

class CapitalContributions extends BaseController
{
    public function index()
    {
        //
    }


    public function capitalContribution(){

        $session = session();

        $mrId = $session->get('usr_mr_id');

        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->where('mr_id',$mrId)->findAll();

        $model = new CapitalContributionModel();

        $capData = $model->where('cm_id',$clientId)->findAll();

      

        return view('CapitalContribution/capitalContribution',['clientData' => $clientData, 'capData' => $capData]);
    }

   

   public function saveCapital()
{
   
    $session = session();

    $mrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $data = [
        'amount'     => $this->request->getPost('amount'),
        'current_amount'   => $this->request->getPost('currentAmount'),
        'mr_id'     => $mrId,
        'cm_id'     => $clientId
    ];

    
    if (empty($data['amount']) || empty($data['current_amount'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'All fields are required.',
        ]);
    }

    $model = new CapitalContributionModel();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Capital Contribution created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Capital Contribution.',
            'errors'  => $model->errors(), 
        ]);
    }
}



public function capitalDetete()
{
    $id = $this->request->getPost('capId');

    $model = new CapitalContributionModel(); 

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



  public function updateCapital()
{
    $id = $this->request->getPost('capId');

    $data = [
        'amount'          => $this->request->getPost('amount'),
        'current_amount'  => $this->request->getPost('currentAmount'),
    ];

    // Basic validation
    if (empty($data['amount']) || empty($data['current_amount'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'All fields are required.',
        ]);
    }

    $model = new CapitalContributionModel();

    // Update record
    if ($model->update($id, $data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Capital Contribution updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Capital Contribution.',
            'errors'  => $model->errors(), // Validation errors if any
        ]);
    }
}



}
