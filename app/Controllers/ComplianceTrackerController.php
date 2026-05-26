<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\ComplianceCreations;

class ComplianceTrackerController extends BaseController
{
    public function index()
    {
        //
    }



    public function complianceTracker(){

    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    $clientModel = new ClientMaster();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $model = new ComplianceCreations(); 
     
    $data = $model->where('cm_id',$clientId)->findAll();
      
      return view('ComplianceTracker/complianceTracker',
        [
            'clientData' => $clientData,
            'data'       => $data
        ]);
    }






}
