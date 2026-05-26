<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DirectorMaster;
use App\Models\ClientMaster;

class DirectorsMaster extends BaseController
{
    public function index()
    {
        //
    }


    public function directorsList(){

        $directorModel = new \App\Models\DirectorMaster();

       $directorData = $directorModel->findAll(); 


        return view('DirectorMaster/directorList',[
            'directorData' => $directorData
        ]);
    }

    public function directorsAdd(){

        $clientModel = new ClientMaster();

        $clientData = $clientModel->findAll();

        return view('DirectorMaster/director',[
            'clientData' => $clientData
        ]);
    }


    public function directorsSave() {
    
    $name = $this->request->getPost('name');
    $nickName = $this->request->getPost('nickName');
    $din = $this->request->getPost('din'); 
    $dob = $this->request->getPost('dob');
    $pan = $this->request->getPost('pan');
    $mobile = $this->request->getPost('mobile');
    $email = $this->request->getPost('bankEmail');
    $aadhar = $this->request->getPost('aadhar');
    $passport = $this->request->getPost('passport'); 
    $residential = $this->request->getPost('residential');
    $nationality = $this->request->getPost('nationality');
    $poi = $this->request->getPost('poi');
    $languages = $this->request->getPost('languages');
    $highEducation = $this->request->getPost('highestEducation');
    $occupation = $this->request->getPost('occupation');
    $fatherName = $this->request->getPost('fatherName');
    $motherName = $this->request->getPost('motherName');
    $spouse = $this->request->getPost('spouse');
    $placeOfBirth = $this->request->getPost('placeOfBirth');

    $add1 = $this->request->getPost('add1');
    $add2 = $this->request->getPost('add2');
    $add3 = $this->request->getPost('add3');
    $state = $this->request->getPost('state');
    $pinCode = $this->request->getPost('pin_code');

    $photoFile = $this->request->getFile('photo');
    $photoName = null;

    if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
        $photoName = $photoFile->getRandomName(); 

        if (!is_dir(FCPATH . 'assets/images')) {
            mkdir(FCPATH . 'assets/images', 0777, true);
        }

        if (!$photoFile->move(FCPATH . 'assets/images/', $photoName)) { 
            session()->setFlashdata('error', 'File upload failed!');
            return redirect()->back();
        }
    }

    

    $data = [
        'dm_name' => $name,
        'dm_nick_name' => $nickName,
        'dm_din' => $din,
        'dm_dob' => $dob,
        'dm_pan' => $pan,
        'dm_contact_no' => $mobile,
        'dm_email' => $email,
        'dm_aadhar_card' => $aadhar,
        'dm_passport_no' => $passport,
        'dm_resedential_status' => $residential,
        'dm_nationality' => $nationality,
        'dm_POI' => $poi,
        'dm_language' => $languages,
        'dm_hy_edu' => $highEducation,
        'dm_occu' => $occupation,
        'dm_father_name' => $fatherName,
        'dm_mother_name' => $motherName,
        'dm_spouse_name' => $spouse,
        'dm_plc_birth' => $placeOfBirth, 
        'dm_photo_path' => ($photoName) ? 'assets/images/' . $photoName : null,
        'dm_pr_add1' => $add1,
        'dm_pr_add2' => $add2,
        'dm_pr_add3' => $add3,
        'dm_pr_state' => $state,
        'dm_pr_pin' => $pinCode,
        

    ];


 
    $directorModel = new \App\Models\DirectorMaster();
    
    if (!$directorModel->save($data)) {
        echo "<pre>";
        print_r($directorModel->errors()); 
        echo "</pre>";
        exit();
    }

    session()->setFlashdata('success', 'Director added successfully!');
    return redirect()->to(base_url('/directorList'));
}

public function edit($id) {
    $directorModel = new \App\Models\DirectorMaster();
    $directorData = $directorModel->find($id);

    if (!$directorData) {
        session()->setFlashdata('error', 'Director not found.');
        return redirect()->to(base_url('/directorList'));
    }

    return view('DirectorMaster/directorEdit',[
        'directorData' => $directorData
    ]);
}



public function Update() {

    $directorModel = new \App\Models\DirectorMaster();

    $id = $this->request->getPost('directorId'); 

   

    $existingPhoto = $this->request->getPost('existing_photo');

    
    $data = [
        'dm_name' => $this->request->getPost('name'),
        'dm_nick_name' => $this->request->getPost('nickName'),
        'dm_din' => $this->request->getPost('din'),
        'dm_dob' => $this->request->getPost('dob'),
        'dm_pan' => $this->request->getPost('pan'),
        'dm_contact_no' => $this->request->getPost('mobile'),
        'dm_email' => $this->request->getPost('bankEmail'),
        'dm_aadhar_card' => $this->request->getPost('aadhar'),
        'dm_passport_no' => $this->request->getPost('passport'),
        'dm_resedential_status' => $this->request->getPost('residential'),
        'dm_nationality' => $this->request->getPost('nationality'),
        'dm_POI' => $this->request->getPost('poi'),
        'dm_language' => $this->request->getPost('languages'),
        'dm_hy_edu' => $this->request->getPost('highestEducation'),
        'dm_occu' => $this->request->getPost('occupation'),
        'dm_father_name' => $this->request->getPost('fatherName'),
        'dm_mother_name' => $this->request->getPost('motherName'),
        'dm_spouse_name' => $this->request->getPost('spouse'),
        'dm_plc_birth' => $this->request->getPost('placeOfBirth')
    ];


    $photoFile = $this->request->getFile('photo');

    if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
        $photoName = $photoFile->getRandomName();

        
        if (!is_dir(FCPATH . 'assets/images')) {
            mkdir(FCPATH . 'assets/images', 0777, true);
        }

       
        if ($photoFile->move(FCPATH . 'assets/images/', $photoName)) {
            // Assign new photo path
            $data['dm_photo_path'] = 'assets/images/' . $photoName;

            
            if (!empty($existingPhoto) && file_exists(FCPATH . $existingPhoto)) {
                unlink(FCPATH . $existingPhoto);
            }
        }
    } else {
      
        if (!empty($existingPhoto)) {
            $data['dm_photo_path'] = $existingPhoto;
        }
    }

  
    if ($id) {
        $directorModel->update($id, $data);
        session()->setFlashdata('success', 'Director updated successfully!');
    } else {
        session()->setFlashdata('error', 'Director Not Updated!');
    }

    return redirect()->to(base_url('/directorList'));
}



public function delete($id)
{
    $directorModel = new \App\Models\DirectorMaster();
    $directorModel->delete($id);
    
    session()->setFlashdata('success', 'Director deleted successfully.');
    return redirect()->to(base_url('/directorList'));
}





}
