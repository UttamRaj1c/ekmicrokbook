<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\ShareholderMasterModel;
use App\Models\Partner;

class PartnersPartnership extends BaseController
{
    public function index()
    {
        //
    }


    public function partner()
{
    $session = session();
    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel       = new ClientMaster();
    $shareholderModel  = new ShareholderMasterModel();
    $partnerModel      = new Partner();

    $clientData     = $clientModel->where('mr_id', $mrId)->findAll();
    $partnerData    = $partnerModel->getPartnersWithShareholder($clientId);
    $shareholderData = $shareholderModel->where('cm_id', $clientId)->findAll();

    return view('PartnershipPartners/partnershipPartners', [
        'clientData'     => $clientData,
        'shareholderData'=> $shareholderData,
        'partnerData'   => $partnerData
       
    ]);
}




 public function savePartner()
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $request = $this->request;

    $data = [
        'shm_id'                   => $request->getPost('shmId'),
        'llp_folio_no'            => $request->getPost('folio_no'),
        'llp_contribution'        => $request->getPost('contribution'),
        'llp_amt_of_contribution' => $request->getPost('amtOfContribution'), 
        'llp_profit'              => $request->getPost('profit'),
        'llp_date_since'          => $request->getPost('dateSince'),
        'cm_id'                   => $clientId,
        'mr_id'                   => $mrId
    ];

    // Validation: Ensure 'shm_id' is selected
    if (empty($data['shm_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please select a name.',
        ]);
    }

    $model = new \App\Models\Partner();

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


public function deletePartner()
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


public function partnerEdit($id)
{
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel   = new ClientMaster();
   $shareholderModel  = new ShareholderMasterModel();
    $partnerModel  = new Partner();

    $clientData   = $clientModel->where('mr_id', $mrId)->findAll();
   $shareholderData = $shareholderModel->where('cm_id', $clientId)->findAll();
    $partnerData  = $partnerModel->find($id);
     




    return view('PartnershipPartners/partnershipPartnersEdit', [
        'clientData'   => $clientData,
        'shareholderData'=> $shareholderData,
        'partnerData'  => $partnerData
    ]);
}


public function updatePartner()
{

    $id = $this->request->getPost('paId');

    $data = [
        'shm_id'                    => $this->request->getPost('dm_id'),
        'llp_folio_no'             => $this->request->getPost('folio_no'),
        'llp_contribution'         => $this->request->getPost('contribution'),
        'llp_amt_of_contribution'  => $this->request->getPost('amt_of_contribution'), 
        'llp_profit'               => $this->request->getPost('profit'),
        'llp_date_since'           => $this->request->getPost('date_since'),
    ];

   

    if (empty($data['shm_id'])) {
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
