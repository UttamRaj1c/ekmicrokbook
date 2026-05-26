<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;

class AjaxController extends BaseController
{
    public function index()
    {
        return view('authentication/sign-up');
    }


    public function checkEmail()
    {

    if ($this->request->isAJAX())
     {
        $email = $this->request->getPost('email');

        

        if (empty($email))
         {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email is required.'
            ]);
        }

        $signUpModel = new \App\Models\SignUp();
        $user = $signUpModel->where('mr_contact_email', $email)->first();

        if ($user)
         {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => '<span style="color: red;">Email exists in the Database.</span>'
            ]);
        } else 
        {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => ''
            ]);
        }
    }

    return $this->response->setJSON([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
  }

 
    
    public function getPrintZoneData()
    {

    $printZoneId = $this->request->getPost('print_zone');
       
        if ($printZoneId) {
            
            $printZoneModel = new \App\Models\PrintZones();
            
           
            $printZoneData = $printZoneModel->where('wmdp_id', $printZoneId)->first();

            if ($printZoneData) {
                
                $printZoneValueModel = new \App\Models\PrintZonesValues();
                $printZoneValues = $printZoneValueModel->where('wmdp_id', $printZoneData['wmdp_id'])->findAll();

                
                $data = [
                    'printZoneData' => $printZoneData,      
                    'printZoneValues' => $printZoneValues    
                ];

                
                return $this->response->setJSON($data);
            } else {
                
                return $this->response->setJSON(['error' => 'No print zone found']);
            }
        } else {
           
            return $this->response->setJSON(['error' => 'Invalid print zone ID']);
        }

   
    return $this->response->setJSON(['error' => 'Invalid request']);
   }




   public function checkName()
    {
        try {
            if ($this->request->isAJAX()) {
                $nickName = $this->request->getPost('nick_name');

              

                
                $clientModel = new ClientMaster(); 

                
                $exists = $clientModel->where('cm_nick_name', $nickName)->first();


                   

                if ($exists) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Nick Name already exists!']);
                } else {
                    return $this->response->setJSON(['status' => 'success', 'message' => 'Nick Name is available!']);
                }
            } else {
                throw new \Exception("Invalid request type!");
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
    

 


}



