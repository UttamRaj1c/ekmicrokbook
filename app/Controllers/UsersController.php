<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Users;
use App\Models\UsrLogin;
use App\Models\SignUp;
use CodeIgniter\I18n\Time;

class UsersController extends BaseController
{
    public function index()
    {
        //
    }

    /*public function usersList(){

        $usersModel = new UsrLogin();

        $usersData = $usersModel->findAll();

        return view('Users/users-list',[
            'usersData' => $usersData
        ]);
    }*/

    public function usersList()
{
    $db = \Config\Database::connect();

    $builder = $db->table('usr_login');
    $builder->select('usr_login.*, ekm_master_reg.mr_contact_name'); 
    $builder->join('ekm_master_reg', 'ekm_master_reg.mr_id = usr_login.usr_mr_id', 'left');

    $usersData = $builder->get()->getResultArray();


    return view('Users/users-list', [
        'usersData' => $usersData
    ]);
}

 public function usersView($id)
{
    $usrModel = new UsrLogin();
    $usersModel = new SignUp();

    $data = $usrModel->where('usr_li_id', $id)->first();



    if (!$data) {
        return redirect()->back()->with('error', 'User not found.');
    }

    $mr_id = $data['usr_mr_id'];

    $usersData = $usersModel->where('mr_id', $mr_id)->first();

   
    if (!$usersData) {
        return redirect()->back()->with('error', 'Related user data not found.');
    }

    return view('Users/users-view', [
        'usersData' => $usersData
    ]);
}

public function usersEdit($id){

    $signUpModel = new SignUp();

    $usrModel = new UsrLogin();

    $signUpData = $signUpModel->find($id);

    $mr_id = $signUpData['mr_id'];

    $usrData = $usrModel->where('usr_mr_id',$mr_id)->first();


    return view ('Users/users-edit',[
        'signUpData' => $signUpData,
        'usrData' => $usrData
    ]);
}


public function usersUpdate()
{
    $id = $this->request->getPost('mr_id');

    $signUpModel = new \App\Models\SignUp();
    $usrLoginModel = new \App\Models\UsrLogin();

    $signUpData = $signUpModel->find($id);
    if (!$signUpData) {
        session()->setFlashdata('error', 'User not found.');
        return redirect()->to(base_url('/users-list'));
    }

    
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
    $status = $this->request->getPost('status');


    
    $hashedPassword = $signUpData['mr_passkey'];
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    }

   
    $signData = [
        'mr_Usr_id'          => $email,
        'mr_passkey'         => $hashedPassword,
        'mr_company_name'    => $companyName,
        'mr_dof'             => $dof,
        'mr_gstin'           => $gst_no,
        'mr_pan'             => $pan_no,
        'mr_tan'             => $tan_no,
        'mr_esic'            => $esic,
        'mr_epf'             => $epf,
        'mr_add1'            => $address1,
        'mr_add2'            => $address2,
        'mr_add3'            => $address3,
        'mr_state'           => $state,
        'mr_pin_code'        => $pin_code,
        'mr_contact_name'    => $contact_name,
        'mr_contact_no'      => $contact_no,
        'mr_contact_email'   => $email,
        'mr_Is_Email_Verified' => 'N',
        'mr_date_reg'        => Time::now()->toDateTimeString()
    ];

    
    $signUpModel->update($id, $signData);

  
    $existingUser = $usrLoginModel->where('usr_mr_id', $id)->first();
    $usrLogin = [
        'usr_mr_id'    => $id,
        'usr_name'     => $email,
        'usr_pass'     => $hashedPassword,
        'usr_type'     => 'CLT-Admin',
        'usr_active'   => $status,
        'usr_date_reg' => Time::now()->toDateTimeString()
    ];

    if ($existingUser) {
        $usrLoginModel->update($existingUser['usr_id'], $usrLogin);
    } else {
        $usrLoginModel->insert($usrLogin);
    }

    session()->setFlashdata('success', 'User updated successfully.');
    
    return redirect()->to(previous_url());
}





   public function usersDelete($id)
{
    $signUpModel = new SignUp();

    $usrModel = new UsrLogin();

    $usrData = $usrModel->find($id);

    if ($usrData) {

        $usrModel->delete($id);

        $signUpModel->where('mr_id', $usrData['usr_mr_id'])->delete();

        session()->setFlashdata('success', 'Deleted successfully!');
    } else {
        session()->setFlashdata('error', 'Data not found.');
    }

    return redirect()->to(previous_url());
}


   
}
