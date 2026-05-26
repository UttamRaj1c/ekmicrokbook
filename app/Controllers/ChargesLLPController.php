<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\ChargesLLP;

class ChargesLLPController extends BaseController
{
    public function index()
    {
        //
    }


 public function chargesLLP()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $chargesModel = new ChargesLLP();
    
    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $chargesData = $chargesModel->where('cm_id',$clientId)->findAll();
   
    return view('ChargesLLP/chargesLLP',
        [
            'clientData' => $clientData,
            'directorData' => $directorData,
            'chargesData'  => $chargesData
        ]
    );
}


public function saveCharges()
{
    

     $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');


    $data = [
        'llp_charge_id'                    => $this->request->getPost('chargesId'),
        'llp_last_action'             => $this->request->getPost('lastAction'),
        'llp_amount'             => $this->request->getPost('amount'),
        'llp_bank_name'            => $this->request->getPost('bankName'),
        'llp_dt_of_creation'             => $this->request->getPost('dtOfCreation'),
        'llp_dt_of_satisfaction'             => $this->request->getPost('dtOfSatisfation'),
        'llp_security'             => $this->request->getPost('security'),
        'llp_comments'             => $this->request->getPost('comments'),
        'cm_id'                    => $clientId,
        'mr_id'                    => $mrId
    ];

    $model = new ChargesLLP();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Charges LLP Created Successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create charges LLP .',
            'errors'  => $model->errors(),
        ]);
    }
}


public function deleteCharges()
{
    $id = $this->request->getPost('charId');

    $model = new ChargesLLP(); 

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



public function editCharges($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $charModel     = new ChargesLLP();

    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $charData     = $charModel->find($id); 

    return view('ChargesLLP/chargesEditLLP', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'charData'     => $charData 
    ]);
}


public function updateCharges()
{

    $id = $this->request->getPost('charId');
    $data = [
        'llp_charge_id'                    => $this->request->getPost('chargesId'),
        'llp_last_action'             => $this->request->getPost('lastAction'),
        'llp_amount'             => $this->request->getPost('amount'),
        'llp_bank_name'            => $this->request->getPost('bankName'),
        'llp_dt_of_creation'             => $this->request->getPost('dtOfCreation'),
        'llp_dt_of_satisfaction'             => $this->request->getPost('dtOfSatisfation'),
        'llp_security'             => $this->request->getPost('security'),
        'llp_comments'             => $this->request->getPost('comments'),
    ];

    $model = new ChargesLLP();

    if ($model->update($id,$data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Charges LLP Updated Successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update charges LLP .',
            'errors'  => $model->errors(),
        ]);
    }
}







}
