<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\DirectorMaster;
use App\Models\Partner;

class PartnersController extends BaseController
{
    public function index()
    {
        //
    }


   public function partners()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $partnerModel  = new Partner();

    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $partnerData  = $partnerModel->getPartnersWithDirectors($clientId);



    return view('Partners/partners', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'partnerData'  => $partnerData
    ]);
}


 

 public function savePartners()
{

   $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');


    $data = [
        'dm_id'                    => $this->request->getPost('dm_id'),
        'llp_folio_no'             => $this->request->getPost('folio_no'),
        'llp_contribution'         => $this->request->getPost('contribution'),
        'llp_amt_of_contribution'  => $this->request->getPost('amt_of_contribution'), 
        'llp_profit'               => $this->request->getPost('profit'),
        'llp_date_since'           => $this->request->getPost('date_since'),
        'cm_id'                  => $clientId,
        'mr_id'                  => $mrId
    ];

    if (empty($data['dm_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new Partner();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Partner created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create Partner.',
            'errors'  => $model->errors(),
        ]);
    }
}


public function deletePartners()
{
    $id = $this->request->getPost('paId');

    $model = new Partner(); 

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

 public function partnersEdit($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
    $directorModel = new DirectorMaster();
    $partnerModel  = new Partner();

    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
    $directorData = $directorModel->where('cm_id', $clientId)->findAll();
    $partnerData  = $partnerModel->find($id);
     




    return view('Partners/partnersEdit', [
        'clientData'   => $clientData,
        'directorData' => $directorData,
        'partnerData'  => $partnerData
    ]);
}



 public function updatePartners()
{

    $id = $this->request->getPost('paId');

    $data = [
        'dm_id'                    => $this->request->getPost('dm_id'),
        'llp_folio_no'             => $this->request->getPost('folio_no'),
        'llp_contribution'         => $this->request->getPost('contribution'),
        'llp_amt_of_contribution'  => $this->request->getPost('amt_of_contribution'), 
        'llp_profit'               => $this->request->getPost('profit'),
        'llp_date_since'           => $this->request->getPost('date_since'),
    ];

   

    if (empty($data['dm_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Select Name.',
        ]);
    }

    $model = new Partner();

    if ($model->update($id,$data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Partner Updated successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update Partner.',
            'errors'  => $model->errors(),
        ]);
    }
}

















}
