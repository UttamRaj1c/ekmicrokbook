<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SignUp;
use App\Models\UsrLogin;
use CodeIgniter\I18n\Time;
use App\Models\PartyGroupMaster;
use App\Models\CountryMasterModel;

class Authentication extends BaseController
{
    public function index()
    {
        $countryModel = new CountryMasterModel();
        $countries = $countryModel->findAll();

        return view('authentication/sign-up',
            [
                'countries' => $countries
        ]);
    }


    public function signin()
    {
        return view('authentication/sign-in');
    }



public function saveData()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');
    $companyName = $this->request->getPost('company_name');
    $dof = $this->request->getPost('dof');
    $gst_no = $this->request->getPost('gst_no');
    $pan_no = $this->request->getPost('pan_no');
    $tan_no = $this->request->getPost('tan_no');
    $esic = $this->request->getPost('esic');
    $epf = $this->request->getPost('epf');
    $address1 = $this->request->getPost('address1');
    $address2 = $this->request->getPost('address2');
    $address3 = $this->request->getPost('address3');
    $state = $this->request->getPost('state');
    $pin_code = $this->request->getPost('pin_code');
    $contact_name = $this->request->getPost('contact_name');
    $contact_no = $this->request->getPost('contact_no');
    $nameOfUser = $this->request->getPost('type_of_user');
    $typeOfService = $this->request->getPost('name_of_service');
    $name_owner = $this->request->getPost('name_owner');
    $contact_owner = $this->request->getPost('contact_owner');
    $email_owner = $this->request->getPost('email_owner');
    $country_code = $this->request->getPost('country_code');
    
   
    $signUpModel = new \App\Models\SignUp();

    
    $signUpData = [
        'mr_Usr_id' => $email,
        'mr_passkey' => password_hash($password, PASSWORD_BCRYPT),
        'mr_company_name' => $companyName,
        'mr_dof' => $dof,
        'mr_gstin' => $gst_no,
        'mr_pan' => $pan_no,
        'mr_tan' => $tan_no,
        'mr_esic' => $esic,
        'mr_epf' => $epf,
        'mr_add1' => $address1,
        'mr_add2' => $address2,
        'mr_add3' => $address3,
        'mr_state' => $state,
        'mr_pin_code' => $pin_code,
        'mr_contact_name' => $contact_name,
        'mr_contact_no' => $contact_no,
        'mr_contact_email' => $email,
        'mr_type_of_user' => $nameOfUser,
        'mr_name_of_service' => $typeOfService,
        'mr_name_owner' => $name_owner,
        'mr_contact_owner' => $contact_owner,
        'mr_email_owner' => $email_owner,
        'mr_country_code' => $country_code,
        'mr_Is_Email_Verified' => 'N',
        'mr_date_reg' => Time::now()->toDateTimeString()  
    ];

  
    if ($signUpModel->save($signUpData)) {
        
        
        $insertedUser = $signUpModel->where('mr_contact_email', $email)->first();

        
        if ($insertedUser)
         {
            $mr_id = $insertedUser['mr_id'];  

            $mr_passkey = $insertedUser['mr_passkey'];  
        } 
        else {
           
            log_message('error', 'Failed to fetch inserted user data for email: ' . $email);
            session()->setFlashdata('error', 'Failed to fetch user data.');
            return redirect()->to(base_url('sign-up'));
        }

        
        $usrLoginModel = new \App\Models\UsrLogin();

        
        $usrLogin = [
            'usr_mr_id' => $mr_id,
            'usr_name' => $email,
            'usr_pass' => $mr_passkey,
            'usr_type' => 'CLT-Admin',
            'usr_active' => '1',
            'usr_date_reg' => Time::now()->toDateTimeString()  
        ];

        
        if ($usrLoginModel->save($usrLogin)) {
            $this->insertPartyGroup($mr_id);
            session()->setFlashdata('success', 'Account created successfully!');
            return redirect()->to(base_url('/sign-in'));
            
        } else {
        
            log_message('error', 'Failed to insert into UsrLogin for mr_id: ' . $mr_id . '. Errors: ' . json_encode($usrLoginModel->errors()));
            session()->setFlashdata('error', 'Failed to create account.');
            return redirect()->to(base_url('sign-up'));
        }

    } else {
        
        log_message('error', 'Failed to insert into SignUp for email: ' . $email . '. Errors: ' . json_encode($signUpModel->errors()));
        session()->setFlashdata('error', 'Failed to create account.');
        return redirect()->to(base_url('sign-up'));
    }
}




private function insertPartyGroup($mr_id)
{
    $model = new PartyGroupMaster();

    $defaultGroups = ['Professional Group', 'Client Group', 'Ledger Group'];

    $inserted = 0;

    foreach ($defaultGroups as $groupName) {
        $data = [
            'pt_gr_cate_name' => $groupName,
            'mr_id'           => $mr_id,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s')
        ];

        if ($model->insert($data)) {
            $inserted++;
        }
    }

    if ($inserted === count($defaultGroups)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'All party groups created successfully.'
        ]);
    } elseif ($inserted > 0) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Some groups were created, but not all.'
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Party group creation failed.'
        ]);
    }
}







   

public function loginUser()
{
    try {
        $session = session(); 

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $signUpModel = new \App\Models\UsrLogin();
        
        
        $user = $signUpModel->where('usr_name', $email)->first();

        if (!$user) {
            throw new \Exception('Invalid Credentials');
        }

        $hashedPassword = $user['usr_pass'];

        if (!password_verify($password, $hashedPassword)) {
            throw new \Exception('Invalid Credentials');
        }

      
        $mrModel = new \App\Models\SignUp(); 

        $mrDetails = $mrModel->where('mr_id', $user['usr_mr_id'])->first();

        if (!$mrDetails) {
            throw new \Exception('Invalid Credentials');
        }

      
        $sessionData = [
            'usr_mr_id'  => $user['usr_mr_id'],
            'usr_name'   => $mrDetails['mr_contact_name'], 
            'usr_email'  => $mrDetails['mr_contact_email'],
            'usr_company' => $mrDetails['mr_company_name'],
            'logged_in'  => true
        ];

        $session->set($sessionData);

        return redirect()->to(base_url('/clientTypeMaster'))->with('success', 'Login successful!');

    } catch (\Exception $e) {
        return redirect()->to(base_url('/sign-in'))->with('error', $e->getMessage());
    }
}


           
   
}
