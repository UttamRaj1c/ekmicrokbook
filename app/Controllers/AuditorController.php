<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Controllers\BaseController;
use App\Models\ClientMaster;
use App\Models\AuditorMasterModel;
use App\Models\AuditorAppointmentModel;
use App\Models\AuditorPartnerModel;
use App\Models\AuditorPartnerSelect;
use App\Models\FinancialMaster;
use ZipArchive;

class AuditorController extends BaseController
{
    protected $auditorModel;
    protected $clientModel;
    protected $auditorAppointmentModel;
    protected $auditorPartnerModel;

    public function __construct()
    {
        $this->clientModel = new ClientMaster();
        $this->auditorMasterModel = new AuditorMasterModel();
        $this->auditorAppointmentModel = new AuditorAppointmentModel();
        $this->auditorPartnerModel = new AuditorPartnerModel();
    }

    public function auditorList()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');
        
        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $auditorMasterData = $this->auditorMasterModel->getAuditorsByMrId($usrMrId);
        $auditorAppoinmentsModel = new AuditorAppointmentModel();

       $db = \Config\Database::connect();
       $builder = $db->table('ekm_auditor_qk_bm a');
       $builder->select('a.*, fy_from.fy_year as from_fy_label, fy_to.fy_year as to_fy_label');
       $builder->join('ekm_financial_year_master fy_from', 'CAST(a.eau_from AS UNSIGNED) = fy_from.fy_serial_no', 'left');
       $builder->join('ekm_financial_year_master fy_to', 'CAST(a.eau_to AS UNSIGNED) = fy_to.fy_serial_no', 'left');
       $builder->where('a.mr_id', $usrMrId);
       $builder->where('a.cm_id', $clientId);
       $query = $builder->get();
       $auditorAppoinmentsData = $query->getResultArray();

        $auditorPartnerData = $this->auditorPartnerModel->where('mr_id',$usrMrId)->findAll();

        $financialModel = new FinancialMaster();

        $financialData = $financialModel->findAll();

         $modelSelect = new  AuditorPartnerSelect();

        $selectData = $modelSelect->getPartnerDetails($usrMrId);

        /* echo "<pre>";

    print_r($selectData);

    echo "</pre>";
    
    exit();*/

        return view('auditorMaster/auditorList', [
            'clientData' => $clientData,
            'auditorMasterData' => $auditorMasterData,
            'auditorAppoinmentsData' => $auditorAppoinmentsData,
            'auditorPartnerData'    =>$auditorPartnerData,
            'financialData'       => $financialData,
            'selectData'         => $selectData
        ]);
    }



    public function auditorTxnEdit($id)
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientData = $this->clientModel->getClientsByMrId($usrMrId);
    $auditorMasterData = $this->auditorMasterModel->getAuditorsByMrId($usrMrId);
    $auditorPartnerData = $this->auditorPartnerModel->where('mr_id', $usrMrId)->findAll();

    $financialModel = new FinancialMaster();
    $financialData = $financialModel->findAll();

    // Fetch auditor appointment record
    $db = \Config\Database::connect();
    $builder = $db->table('ekm_auditor_qk_bm');
    $builder->where('ekm_auditor_qk_bm', $id); 
    $builder->where('mr_id', $usrMrId);
    $builder->where('cm_id', $clientId);
    $query = $builder->get();
    $auditorAppoinmentsData = $query->getRowArray(); 

    

    return view('auditorMaster/auditorTxnEdit', [
        'clientData'             => $clientData,
        'auditorMasterData'      => $auditorMasterData,
        'auditorPartnerData'     => $auditorPartnerData,
        'financialData'          => $financialData,
        'auditorAppoinmentsData' => $auditorAppoinmentsData, 
    ]);
}




    public function auditorAdd(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientData = $this->clientModel->getClientsByMrId($usrMrId);

        $partnerModel = new AuditorPartnerModel();

        $partnerData = $partnerModel->where('mr_id',$usrMrId)->findAll();
        
        $auditorData = $this->auditorMasterModel->getAuditorsByMrId($usrMrId);

         $modelSelect = new  AuditorPartnerSelect();

        $selectData = $modelSelect->getPartnerDetails($usrMrId);

        $partnerModel = new auditorPartnerModel();

        $auditorDataDetails = $partnerModel->where('mr_id',$usrMrId)->findAll();



        return view('auditorMaster/auditorAdd',[
            'clientData' => $clientData,
            'partnerData' => $partnerData,
            'auditorData' => $auditorData,
            'selectData'  => $selectData,
            'auditorDataDetails' => $auditorDataDetails
        ]);
    }



    public function auditorEdit($id){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        
        $auditorMasterModel = new AuditorMasterModel();

        $auditorMasterData  = $auditorMasterModel->find($id);

        $partnerModel = new auditorPartnerModel();

        $auditorDataDetails = $partnerModel->where('mr_id',$usrMrId)->findAll();

       $partnerModel = new AuditorPartnerModel();

        $partnerData = $partnerModel->where('mr_id',$usrMrId)->findAll();

        $modelSelect = new  AuditorPartnerSelect();

        $selectData = $modelSelect->getPartnerDetails($usrMrId);

        return view('auditorMaster/auditorEdit',[
            'clientData' => $clientData,
            'auditorMasterData' => $auditorMasterData,
            'auditorDataDetails' => $auditorDataDetails,
            'partnerData'        => $partnerData,
            'selectData'        => $selectData

        ]);
    }






     public function auditorAdd2(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $partnerData = $this->auditorPartnerModel->getPartnerByMrId($usrMrId);
        $auditorData = $this->auditorMasterModel->getAuditorsByMrId($usrMrId); 

        return view('auditorMaster/auditorAdd2',[
            'clientData' => $clientData,
            'partnerData' => $partnerData,
            'auditorData' => $auditorData
        ]);
    }

    public function auditorSave()
    {
        $rules = [
            'aud_name' => 'required|max_length[500]',
            'aud_mail' => 'required|valid_email|max_length[500]',
            'aud_type' => 'required|in_list[CA,CS]'
        ];

        $messages = [
            'aud_name' => [
                'required' => 'Auditor name is required.',
                'max_length' => 'Auditor name cannot exceed 500 characters.'
            ],
            'aud_mail' => [
                'required' => 'Email is required.',
                'valid_email' => 'Please provide a valid email address.',
                'max_length' => 'Email cannot exceed 500 characters.'
            ],
            'aud_type' => [
                'required' => 'Auditor type (CA/CS) is required.',
                'in_list' => 'Auditor type must be either CA or CS.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }


        // Additional email existence check
$emailExists = $this->auditorMasterModel->where('aud_mail', $this->request->getPost('aud_mail'))->first();
if ($emailExists) {
    return $this->response->setJSON([
        'status' => 'error',
        'errors' => ['aud_mail' => 'This email is already registered. Please use a different email.']
    ]);
}


        $validData = $this->validator->getValidated();
        $session = session();

        $auditorData = [
        'aud_name' => $validData['aud_name'],
        'aud_mail' => $validData['aud_mail'],
        'aud_type' => $validData['aud_type'],
        'aud_cs_cs' => $this->request->getPost('aud_cs_cs') ?? null,
        'aud_pan' => $this->request->getPost('aud_pan') ?? null,
        'aud_contact' => $this->request->getPost('aud_contact') ?? null,
        'aud_address' => $this->request->getPost('aud_address') ?? null,
        'aud_fm' => $this->request->getPost('aud_fm') ?? null,
        'mr_id' => $session->get('usr_mr_id'),
        'aud_create_date' => date('Y-m-d H:i:s'),
        'aud_update_date' => date('Y-m-d H:i:s')
    ];

        try {
            $saved = $this->auditorMasterModel->insert($auditorData);

            if ($saved) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Auditor details saved successfully',
                    'insert_id' => $this->auditorMasterModel->getInsertID()
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to save auditor details'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }


    public function deleteAuditor()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->auditorMasterModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor record deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Record not found or already deleted'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}


public function auditorAppointmentSave()  
{
    $eauFrom = $this->request->getPost('eau_from');
    $eauTo   = $this->request->getPost('eau_to');
    $id      = $this->request->getPost('aud_txn_id'); 

    if ($eauFrom > $eauTo) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'The "From" date cannot be greater than the "To" date.'
        ]);
    }

    $session = session();
    $mrId = $session->get('usr_mr_id');
    if (!$mrId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Session expired or user not logged in.'
        ]);
    }

    $appointmentData = [
        'cm_id'           => $this->request->getPost('cm_id'),
        'am_id'           => $this->request->getPost('am_id'),
        'am_px_id'        => $this->request->getPost('am_px_id'),
        'adj_date_of_app' => $this->request->getPost('adj_date_of_app'),
        'mr_id'           => $mrId,
        'eau_firm_name'   => $this->request->getPost('eau_firm_name'),
        'eau_auth'        => $this->request->getPost('eau_auth'),
        'eau_app_type'    => $this->request->getPost('eau_app_type'),
        'eau_app_for'     => $this->request->getPost('eau_app_for'),
        'eau_from'        => $eauFrom,
        'eau_to'          => $eauTo,
        'updated_at'      => date('Y-m-d')
    ];

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_auditor_qk_bm');

    try {
        if (!empty($id)) {
            // Update mode
            $builder->where('ekm_auditor_qk_bm', $id); 
            $builder->where('mr_id', $mrId);
            if ($builder->update($appointmentData)) {
                
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Auditor appointment updated successfully.',
                    'update_id' => $id
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update data.'
                ])->setStatusCode(500);
            }
        } else {
            // Insert mode
            $appointmentData['created_at'] = date('Y-m-d');
            if ($builder->insert($appointmentData)) {
                $insertId = $db->insertID();
                $this->insertUploadDocFile($insertId);
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Auditor appointment saved successfully.',
                    'insert_id' => $insertId
                ]);
            } else {
                $error = $db->error();
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to insert data.',
                    'error_code' => $error['code'],
                    'error_message' => $error['message']
                ])->setStatusCode(500);
            }
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Exception: ' . $e->getMessage()
        ])->setStatusCode(500);
    }
}



 public function deleteAuditorAppoinment()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->auditorAppointmentModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor appoinment record deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Record not found or already deleted'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}

public function saveAuditorPartner()
{
    $rules = [
        'aud_own_name' => 'required|max_length[200]',
    ];

    $messages = [
        'aud_own_name' => [
            'required' => 'Owner name is required.',
            'max_length' => 'Owner name cannot exceed 200 characters.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    $partnerData = [
        'aud_own_name' => $validData['aud_own_name'],
        'aud_own_contact' => $this->request->getPost('aud_own_contact'),
        'aud_own_email' => $this->request->getPost('aud_own_email'),
        'am_id' => $this->request->getPost('aud_id'),
        'mr_id' => $session->get('usr_mr_id'),
    ];

    try {
        $saved = $this->auditorPartnerModel->insert($partnerData);

        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor partner saved successfully',
                'insert_id' => $this->auditorPartnerModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save auditor partner'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function updateAuditorPartner()
{
    $rules = [
        'aud_own_name' => 'required|max_length[200]',
    ];

    $messages = [
        'aud_own_name' => [
            'required' => 'Owner name is required.',
            'max_length' => 'Owner name cannot exceed 200 characters.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }
   
    $id = $this->request->getPost('am_id');


    $validData = $this->validator->getValidated();
    $session = session();

    $partnerData = [
        'aud_own_name' => $validData['aud_own_name'],
        'aud_own_contact' => $this->request->getPost('aud_own_contact'),
        'aud_own_email' => $this->request->getPost('aud_own_email'),
    
    ];

    try {
        $saved = $this->auditorPartnerModel->update($id,$partnerData);

        $data =  $this->auditorPartnerModel->where('am_px_id',$id)->first();


        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor Partner Updated Successfully',
                'insert_id' => $data['am_id']
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update auditor partner'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}










    public function deleteAuditorPartner()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->auditorPartnerModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor partner record deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Record not found or already deleted'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}

public function updateAuditorDetails()
{


    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    if ($this->request->isAJAX()) {

        $id = $this->request->getPost('aud_id'); 
        $am_px_id = $this->request->getPost('aud_name'); 
        $aud_pan = $this->request->getPost('aud_pan');
        $aud_mail = $this->request->getPost('aud_email');


        // Use the correct model for the main auditor table
        $model = new AuditorPartnerSelect(); // Replace with your actual model name

        $updateData = [
            'am_px_id'  => $am_px_id,
            'apm_pan'   => $aud_pan,
            'apm_email' => $aud_mail,
            'mr_id'     => $usrMrId
        ];

        $updated = $model->update($id, $updateData);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor details updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update auditor details.'
            ]);
        }
    }

    return $this->response
                ->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid request type.'
                ]);
}


public function auditorSearch()
{
   session()->remove('selected_client_id');
   return view('auditorMaster/auditorSearch');
}

public function auditorSearchDetails()
{

   $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $input = $this->request->getJSON(true);

    $pan  = $input['pan'] ?? null;
    $name = $input['name'] ?? null;
    $contact  = $input['contact'] ?? null;
    $nameFilterType     = $input['name_filter_type'] ?? 'anywhere'; 
    $nameFilterTypePan  = $input['name_filter_type_pan'] ?? 'anywhere';
    $name_filter_type_contact  = $input['name_filter_type_contact'] ?? 'anywhere';

    $model = new AuditorMasterModel();
    $builder = $model;

    $builder = $builder->where('mr_id', $usrMrId);

    // Apply pan filter
    if (!empty($pan)) {
        switch ($nameFilterTypePan) {
            case 'exact':
                $builder = $builder->where('aud_pan', $pan);
                break;
            case 'start':
                $builder = $builder->like('aud_pan', $pan, 'after'); // pan%
                break;
            case 'end':
                $builder = $builder->like('aud_pan', $pan, 'before'); // %pan
                break;
            case 'anywhere':
            default:
                $builder = $builder->like('aud_pan', $pan); // %pan%
                break;
        }
    }

    // Apply name filter
    if (!empty($name)) {
        switch ($nameFilterType) {
            case 'exact':
                $builder = $builder->where('aud_name', $name);
                break;
            case 'start':
                $builder = $builder->like('aud_name', $name, 'after');
                break;
            case 'end':
                $builder = $builder->like('aud_name', $name, 'before');
                break;
            case 'anywhere':
            default:    
                $builder = $builder->like('aud_name', $name);
                break;
        }
    }

    // Apply cotact filter
    if (!empty($contact)) {
        switch ($name_filter_type_contact) {
            case 'exact':
                $builder = $builder->where('aud_contact', $contact);
                break;
            case 'start':
                $builder = $builder->like('aud_contact', $contact, 'after');
                break;
            case 'end':
                $builder = $builder->like('aud_contact', $contact, 'before');
                break;
            case 'anywhere':
            default:
                $builder = $builder->like('aud_contact', $contact);
                break;
        }
    }

    // Fetch matching records
    $data = $builder->findAll();

    // Return response
    if (!empty($data)) {
        return $this->response->setJSON([
            'success' => true,
            'status' => 'existing',
            'message' => 'Shareholder(s) found.',
            'data'    => $data
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'status' => 'new',
            'message' => 'No matching shareholder found.'
        ]);
    }

}

public function auditorEditDetails($id)
{
    
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $model = new AuditorMasterModel();

    $auditorData = $model->find($id);

    $partnerModel = new auditorPartnerModel();

    $partnerData = $partnerModel->where('am_id',$id)->findAll();

    $auditorDataDetails = $partnerModel->findAll();

    $modelSelect = new  AuditorPartnerSelect();

    $selectData = $modelSelect->getPartnerDetails($usrMrId);


     return view('auditorMaster/auditorEdit',
        [
            'auditorData' => $auditorData,
            'partnerData' => $partnerData,
            'auditorDataDetails' => $auditorDataDetails,
            'selectData'  => $selectData
        ]);

}

public function auditorEditDetails2($id)
{
    
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $model = new AuditorMasterModel();

    $auditorData = $model->find($id);

    $partnerModel = new auditorPartnerModel();

    $partnerData = $partnerModel->where('am_id',$id)->findAll();

    $auditorDataDetails = $partnerModel->findAll();

    $modelSelect = new  AuditorPartnerSelect();

    $selectData = $modelSelect->getPartnerDetails($usrMrId);


     return view('auditorMaster/auditorEdit2',
        [
            'auditorData' => $auditorData,
            'partnerData' => $partnerData,
            'auditorDataDetails' => $auditorDataDetails,
            'selectData'  => $selectData
        ]);

}




public function auditorUpdate()
{
    $id = $this->request->getPost('aud_id');
    $email = $this->request->getPost('aud_mail');

    $existing = $this->auditorMasterModel->find($id);
    if (!$existing) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Auditor not found.'
        ]);
    }

    $emailExists = $this->auditorMasterModel
                        ->where('aud_mail', $email)
                        ->where('am_id !=', $id) 
                        ->first();

    if ($emailExists) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'This email is already registered with another auditor.'
        ]);
    }

    $auditorData = [
        'aud_name'        => $this->request->getPost('aud_name') ?? null,
        'aud_mail'        => $email ?? null,
        'aud_type'        => $this->request->getPost('aud_type') ?? null,
        'aud_cs_cs'       => $this->request->getPost('aud_cs_cs') ?? null,
        'aud_pan'         => $this->request->getPost('aud_pan') ?? null,
        'aud_contact'     => $this->request->getPost('aud_contact') ?? null,
        'aud_address'     => $this->request->getPost('aud_address') ?? null,
        'aud_fm'          => $this->request->getPost('aud_fm') ?? null,
        'aud_update_date' => date('Y-m-d H:i:s')
    ];

    try {

        $model = new auditorMasterModel();
        $updated = $model->update($id, $auditorData);

        return $this->response->setJSON([
            'status' => $updated ? 'success' : 'error',
            'message' => $updated ? 'Auditor details updated successfully.' : 'No changes made or update failed.'
        ]);
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function showPartner()
{
    $audId = $this->request->getPost('audId');

    if ($audId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'Auditor' => null,  
        ]);
    }

    if (!$audId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Auditor ID not received.'
        ]);
    }

    $model = new auditorPartnerModel();

    $auditorData = $model->where('am_id',$audId)->findAll();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Auditor Details',
        'data' => $auditorData,
    ]);
}


public function saveAuditorDetails()
{

    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    try {
        $auditorData = [
            'am_px_id'  => $this->request->getPost('aud_name') ?? null,
            'apm_pan'   => $this->request->getPost('aud_pan') ?? null,
            'apm_email' => $this->request->getPost('aud_email') ?? null,
            'mr_id'     => $usrMrId
        ];

        $model = new AuditorPartnerSelect();
        $insertedId = $model->insert($auditorData);  // returns insert ID

        if ($insertedId) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Auditor details saved successfully.',
                'aud_id'  => $insertedId
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Insert failed. Please check data or table structure.'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}


















public function showAuditor()
{
    $audId = $this->request->getPost('audId');

    if ($audId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'Auditor Details' => null,  
        ]);
    }

    if (!$audId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Auditor ID not received.'
        ]);
    }

     $db = \Config\Database::connect();
    $builder = $db->table('auditor_partner am');

    $builder->select('
        am.*, 
        gm.am_id as auditor_id, gm.aud_name as auditor_name, gm.aud_pan as auditor_pan, gm.aud_mail as auditor_email,
        pm.apm_id, pm.apm_pan, pm.apm_email
    ');

    $builder->join('auditor_master gm', 'gm.am_id = am.am_id', 'left');

    $builder->join('auditor_partner_master pm', 'pm.am_px_id = am.am_px_id', 'left');

  
    $builder->where('am.am_id', $id);

    $auditorJoinData = $builder->get()->getResultArray();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Auditor Details',
        'data' => $auditorJoinData,
    ]);
}






    public function deleteAuditorDetails()
{
    $id = $this->request->getPost('id');
    
    try {

        $model = new AuditorPartnerSelect();

        $deleted = $model->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Auditor Details  deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Record not found or already deleted'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function uploadDocFileUpdate()
{
    $request = service('request');
    $session = session();

    $uploadDocType = $request->getPost('uploadDocType');
    $aud           = $request->getPost('aud'); 
    $mr_id         = $session->get('usr_mr_id');
    $files         = $request->getFiles();

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = FCPATH . 'images/auditor/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $uploadedFiles = $files['uploadDocFile'];
    if (!is_array($uploadedFiles)) {
        $uploadedFiles = [$uploadedFiles];
    }

    try {
        $db = \Config\Database::connect();
        $builder = null;

        switch ($uploadDocType) {
            case 'aud_doc':        $builder = $db->table('files_auditor_doc'); break;
            case 'aud_challan':    $builder = $db->table('files_auditor_challange_doc'); break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

        foreach ($uploadedFiles as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $originalName = $file->getClientName();
                $extension    = $file->getClientExtension();
                $timestamp    = time();
                $randomStr    = bin2hex(random_bytes(4));

                
                $finalName    = pathinfo($originalName, PATHINFO_FILENAME) . "_{$timestamp}_{$randomStr}." . $extension;
                $file->move($uploadPath, $finalName);

                $relativePath = 'images/auditor/' . $finalName;

                $docData = [
                    'refference_id' => $aud,
                    'original_name' => $originalName,
                    'file_name'     => $finalName,
                    'file_path'     => $relativePath,
                    'file_type'     => $file->getClientMimeType(),
                    'file_size'     => $file->getSize(),
                    'uploaded_by'   => $mr_id,
                    'created_at'    => date('Y-m-d H:i:s')
                ];

                $builder->insert($docData);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Files uploaded and saved to database successfully.'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Doc upload DB insert failed: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}

public function uploadDocFileNew()
{
    $request = service('request');
    $session = session(); 

    $uploadDocType = $request->getPost('uploadDocType');
    $refferenceId  = $request->getPost('refference_id'); 
    $files         = $request->getFiles();

    if (empty($uploadDocType)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Document type is required.'
        ]);
    }

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = 'images/auditor/temp/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $savedFiles = [];

    foreach ($files['uploadDocFile'] as $file) {
        if ($file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getClientName();
            $extension    = $file->getClientExtension();
            $baseName     = pathinfo($originalName, PATHINFO_FILENAME);
            $shortName    = strlen($baseName) > 10 ? substr($baseName, 0, 10) : $baseName;
            $timestamp    = time();
            $finalName    = $uploadDocType . '_' . $timestamp . '_' . $shortName . '.' . $extension;

            $file->move($uploadPath, $finalName);

            $savedFiles[] = [
                'doc_type'       => $uploadDocType,
                'refference_id'  => $refferenceId ?? null,
                'file_path'      => $uploadPath . $finalName,
                'original_name'  => $originalName,
                'upload_date'    => date('Y-m-d'),
            ];
        }
    }

    
    $existingUploads = $session->get('uploaded_documents') ?? [];

    foreach ($savedFiles as $newFile) {
        $existingUploads[] = $newFile;
    }

    $session->set('uploaded_documents', $existingUploads);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Files uploaded and stored in session successfully.',
        'files'   => $savedFiles
    ]);
}


private function insertUploadDocFile($aud)
{
    $session = session();
    $mr_id   = $session->get('usr_mr_id');
    $files   = $session->get('uploaded_documents');

    if (empty($files) || !is_array($files)) {
        return;
    }

    $db = \Config\Database::connect();

    foreach ($files as $file) {
        if (empty($file['file_path']) || empty($file['doc_type'])) {
            continue; // skip invalid entries
        }

        $uploadDocType = $file['doc_type'];

        switch ($uploadDocType) {
            case 'aud_doc':
                $builder = $db->table('files_auditor_doc');
                break;
            case 'aud_challan':
                $builder = $db->table('files_auditor_challange_doc');
                break;
            default:
                continue 2; 
        }

        $fullPath = FCPATH . $file['file_path'];
        if (!file_exists($fullPath)) {
            continue;
        }

        $builder->insert([
            'refference_id' => $aud,
            'original_name' => $file['original_name'] ?? basename($file['file_path']),
            'file_name'     => basename($file['file_path']),
            'file_path'     => $file['file_path'],
            'file_type'     => mime_content_type($fullPath),
            'file_size'     => filesize($fullPath),
            'uploaded_by'   => $mr_id,
            'created_at'    => date('Y-m-d H:i:s')
        ]);
    }

    $session->remove('uploaded_documents');
}


public function fetchUploadedFiles()
{
    try {
        $aud = $this->request->getPost('aud');
        $docType = $this->request->getPost('docType');

      

        $session = session();
        $tempFiles = $session->get('uploaded_documents'); 
        $fileList = [];

       
        if (!empty($tempFiles) && is_array($tempFiles)) {
            foreach ($tempFiles as $file) {
                if ($file['refference_id'] == $aud && $file['doc_type'] == $docType) {
                    $fileList[] = [
                        'id'   => null, 
                        'name' => $file['original_name'],
                        'url'  => base_url($file['file_path']),
                        'temp' => true 
                    ];
                }
            }

            if (!empty($fileList)) {
                return $this->response->setJSON([
                    'success' => true,
                    'files'   => $fileList
                ]);
            }
        }


  if (empty($aud)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Auditor ID is required.'
            ]);
        }
        
        $db = \Config\Database::connect();
        $builder = null;

        switch ($docType) {
            case 'aud_doc':
                $builder = $db->table('files_auditor_doc');
                break;
            case 'aud_challan':
                $builder = $db->table('files_auditor_challange_doc');
                break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

        $dbFiles = $builder->where('refference_id', $aud)->get()->getResultArray();

        foreach ($dbFiles as $file) {
            $fileList[] = [
                'id'   => $file['id'] ?? '',
                'name' => $file['original_name'] ?? basename($file['file_path']),
                'url'  => base_url($file['file_path']),
                'temp' => false // From DB
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'files'   => $fileList
        ]);
    } catch (\Throwable $e) {
        log_message('error', 'Error fetching files: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ])->setStatusCode(500);
    }
}

public function deleteUploadedFile()
{
    try {
        $request = $this->request;

        $fileIds = $request->getPost('fileIds');
        $aud     = trim($request->getPost('aud'));
        $docType = strtolower(trim($request->getPost('docType')));

        
        if (empty($fileIds) || empty($din) || empty($docType)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required parameters (fileIds, aud, docType).'
            ]);
        }

        
        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }

        
        $fileIds = array_filter($fileIds, 'is_numeric');

        if (empty($fileIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file ID(s) provided.'
            ]);
        }

       
        $tableMap = [
            'aud_doc'      => 'files_auditor_challange_doc',
            'aud_challan'  => 'files_auditor_challange_doc',
        ];

        if (!isset($tableMap[$docType])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid document type.'
            ]);
        }

        $tableName = $tableMap[$docType];
        $db = \Config\Database::connect();
        $builder = $db->table($tableName);

        $successCount = 0;
        $errors = [];

        foreach ($fileIds as $fileId) {
            $file = $builder->where('id', $fileId)
                            ->where('refference_id', $din)
                            ->get()
                            ->getRowArray();

            if ($file) {
                $filePath = FCPATH . $file['file_path'];

                
                if (file_exists($filePath)) {
                    if (!unlink($filePath)) {
                        $errors[] = "Could not delete file from disk: {$filePath}";
                        continue;
                    }
                }

                
                $builder->where('id', $fileId)->delete();
                $successCount++;

                log_message('info', "Deleted file ID: {$fileId}, DIN: {$aud}, Path: {$filePath}");
            } else {
                $errors[] = "File with ID {$fileId} not found for DIN {$aud}.";
            }
        }

        
        if (!empty($errors)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Partial success. {$successCount} file(s) deleted. Errors: " . implode('; ', $errors)
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "{$successCount} file(s) deleted successfully."
        ]);

    } catch (\Throwable $e) {
        log_message('critical', 'Exception in deleteUploadedFile: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ]);
    }
}


public function createZipFromFiles()
{
    try {
        $json = $this->request->getJSON(true);  
        $files = $json['files'] ?? [];

        if (empty($files)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No files provided.'
            ]);
        }

        
        $zip = new ZipArchive();
        $zipFileName = 'documents' . '.zip';
        $zipPath = WRITEPATH . 'zips/' . $zipFileName;

        
        if (!is_dir(WRITEPATH . 'zips')) {
            mkdir(WRITEPATH . 'zips', 0777, true);
        }

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create ZIP file.'
            ]);
        }

        foreach ($files as $file) {
            $fileName = $file['fileName'];
            $filePath = $file['filePath'];

           
            $parsedUrl = parse_url($filePath);
            $serverPath = FCPATH . ltrim(urldecode($parsedUrl['path']), '/\\');

            if (file_exists($serverPath)) {
                $zip->addFile($serverPath, $fileName);
            } else {
                log_message('warning', "File not found: $serverPath");
            }
        }

        $zip->close();

        
        return $this->response->setJSON([
            'success' => true,
            'file' => $zipFileName
        ]);

    } catch (\Throwable $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
}


public function serveZip($filename)
{
    $filePath = WRITEPATH . 'zips/' . $filename;

    if (!file_exists($filePath)) {
        return show_404();
    }

    return $this->response->download($filePath, null)->setFileName($filename);
}


public function deleteUploadedFileDirector(){

    $request = $this->request;

    $fileIds = $request->getPost('fileIds'); 
    $aud = $request->getPost('aud');
    $docType = strtolower($request->getPost('docType'));

}















}