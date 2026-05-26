<?php
namespace App\Controllers;

use Config\Database;
use CodeIgniter\HTTP\ResponseInterface;
use App\Controllers\BaseController;
use App\Models\DirectorMaster;
use App\Models\ClientMaster;
use App\Models\DirectorAddressModel;
use App\Models\DirectorTransactionModel;
use App\Models\CountryMasterModel;
use App\Models\AddressTypeModel;
use App\Models\CommitteeTransactionModel;
use App\Models\ClientDocumentModel;
use App\Models\ClientChargesModel;
use App\Models\ShareholderMasterModel;
use ZipArchive;

class DirectorController extends BaseController
{
    protected $db;
    protected $directorModel;
    protected $clientModel;
    protected $directorAddressModel;
    protected $directorTransactionModel;
    protected $countryModel;
    protected $addressTypeModel;    
    protected $committeeTransactionModel;    
    protected $clientDocumentModel;    
    protected $clientChargesModel;    

    public function __construct()
    {

        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }

        $this->directorModel = new DirectorMaster();
        $this->clientModel = new ClientMaster();
        $this->countryModel = new CountryMasterModel();
        $this->addressTypeModel = new AddressTypeModel();
        $this->committeeTransactionModel = new CommitteeTransactionModel();
        $this->clientDocumentModel = new ClientDocumentModel();
        $this->clientChargesModel = new ClientChargesModel();
        $this->directorTransactionModel = new DirectorTransactionModel();
        $this->db = Database::connect();
    }

    public function clientCharges()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->getClientsByMrId($usrMrId);
        $directorData = $this->directorModel->getDirectorByClientId($clientId); 

        return view('directorMaster/clientCharges', [
            'clientData' => $clientData
        ]);
    }

   public function clientChargesSave()
{
    

    $validation = \Config\Services::validation();
    $request = $this->request;

   
    $rules = [
        'charge_id'       => 'required|numeric',
        'last_action'     => 'required',
        'bank'            => 'required|string',
        'amount'          => 'required|numeric',
        'date_creation'   => 'permit_empty|valid_date',
        'date_satisfaction' => 'permit_empty|valid_date',
        'security'        => 'permit_empty|string',
        'comments'        => 'permit_empty|string',
        'document_file'   => 'uploaded[document_file]|max_size[document_file,2048]|ext_in[document_file,jpg,jpeg,png,pdf]',
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $validation->getErrors()
        ]);
    }

    $file = $request->getFile('document_file');
    if ($file && $file->isValid()) {
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/clientCharges', $newName);
    }

    
    $session = session();

    $data = [
        'mr_id'             => $session->get('usr_mr_id'),
        'cm_id'             => $session->get('selected_client_id'),
        'charge_id'         => $request->getPost('charge_id'),
        'last_action'       => $request->getPost('last_action'),
        'bank'              => $request->getPost('bank'),
        'amount'            => $request->getPost('amount'),
        'date_creation'     => $request->getPost('date_creation'),
        'date_satisfaction' => $request->getPost('date_satisfaction'),
        'security'          => $request->getPost('security'),
        'comments'          => $request->getPost('comments'),
        'file_name'         => isset($newName) ? $newName : '',
        'created_at'        => date('Y-m-d H:i:s'),
    ];

    if(!$request->getPost('date_creation')){
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to save charge data.',
        ]);
    }


    $model = new \App\Models\ClientChargesModel();
    if ($model->insert($data)) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Charge saved successfully'
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to save charge data.',
        ]);
    }
}

public function loadSavedClientChargesData($value='')
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        $model = new \App\Models\ClientChargesModel();
        $chargesData = $model->getClientChargesDataByMrId($usrMrId);

    return view('directorMaster/clientChargesList', [
        'chargesData' => $chargesData
    ]);
    }

    public function viewclientUploadChargesDoc($filename)
{
    $filePath = WRITEPATH . 'uploads/clientCharges/' . $filename;

    if (!file_exists($filePath)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("File not found");
    }

    return $this->response
        ->setHeader('Content-Type', mime_content_type($filePath))
        ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
        ->setBody(file_get_contents($filePath));
}




    public function clientDocuments()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->getClientsByMrId($usrMrId);
        $directorData = $this->directorModel->getDirectorByClientId($clientId); 

        return view('directorMaster/clientDocuments', [
            'clientData' => $clientData
        ]);
    }

    public function loadSavedClientDocumentData($value='')
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        $docData = $this->clientDocumentModel->getClientDocumentDataByMrId($usrMrId);

    return view('directorMaster/clientDocumentsList', [
        'docData' => $docData
    ]);
    }

    public function viewclientUploadDoc($filename)
{
    $filePath = WRITEPATH . 'uploads/clientDocuments/' . $filename;

    if (!file_exists($filePath)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("File not found");
    }

    return $this->response
        ->setHeader('Content-Type', mime_content_type($filePath))
        ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
        ->setBody(file_get_contents($filePath));
}


public function clientDocumentsSave()
{
    // Validate AJAX request
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid request'
        ]);
    }

    $rules = [
    'document_date' => 'required|valid_date',
    'department' => 'required|max_length[100]',
    'section' => 'required|in_list[Creation.Modification,Satisfaction]',
    'document_name' => 'required|max_length[255]',
    'document_file' => 'uploaded[document_file]|max_size[document_file,5120]|mime_in[document_file,image/jpeg,image/png,application/pdf]'
];

$customErrors = [
    'document_date' => [
        'required' => 'Please select a document date',
        'valid_date' => 'Please enter a valid date'
    ],
    'department' => [
        'required' => 'Department name is required',
        'max_length' => 'Department name cannot exceed 100 characters'
    ],
    'section' => [
        'required' => 'Please select a section',
        'in_list' => 'Please select either Creation.Modification or Satisfaction'
    ],
    'document_name' => [
        'required' => 'Document name is required',
        'max_length' => 'Document name cannot exceed 255 characters'
    ],
    'document_file' => [
        'uploaded' => 'Please upload a document file',
        'max_size' => 'File size must be less than 5MB',
        'mime_in' => 'Only JPEG, PNG, and PDF files are allowed'
    ]
];

if (!$this->validate($rules, $customErrors)) {
    return $this->response->setJSON([
        'status' => 'error',
        'errors' => $this->validator->getErrors(),
        'message' => 'Please correct the following errors'
    ]);
}
    // Process file upload
    $filePath = null;
    $file = $this->request->getFile('document_file');
    if ($file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/clientDocuments', $newName);
        $filePath = $newName;
    }

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    // Prepare data for database
    $documentData = [
        'cm_id' => $clientId,
        'document_date' => $this->request->getPost('document_date'),
        'department' => $this->request->getPost('department'),
        'section' => $this->request->getPost('section'),
        'document_name' => $this->request->getPost('document_name'),
        'comments' => $this->request->getPost('comments'),
        'file_path' => $filePath,
        'mr_id' => $usrMrId,
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Save to database using the properly initialized model
    try {
        if ($this->clientDocumentModel->insert($documentData)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Document saved successfully',
                'data' => $documentData
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save document',
                'errors' => $this->clientDocumentModel->errors()
            ]);
        }
    } catch (\Exception $e) {
        log_message('error', 'Document save error: ' . $e->getMessage());
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Server error occurred while saving document'
        ]);
    }
}

    public function directorsList()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();
        $clientData = $clientModel->getClientsByMrId($usrMrId); 
        $directorData = $this->directorModel->getDirectorByUserId($usrMrId);
        
        $directorTransactionData = $this->directorTransactionModel->getDirectorTransactionByClientId($clientId,$usrMrId);
         
       
         $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
         
         $addressModel = new DirectorAddressModel();

         $addressData = $addressModel->findAll();

         $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

        return view('directorMaster/directorList', [
            'clientData'           => $clientData,
            'countries'            => $countries,
            'directorData'         => $directorData,
            'addressData'          => $addressData,
            'addressTypes'         => $addressTypes,
            'directorTransactionData' => $directorTransactionData
        ]);
    }

    public function directorsAdd(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');
        
        $clientModel = new ClientMaster();
        

        $clientData = $clientModel->getClientsByMrId($usrMrId);
        
         $addressModel = new DirectorAddressModel();

         $addressData = $addressModel->findAll();

        
        $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
        
        $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();
        
        $directorData = $this->directorModel->where('mr_id',$usrMrId)->findAll();



        return view('directorMaster/directorAdd', [
            'clientData' => $clientData,
            'addressData' => $addressData,
            'countries' => $countries,
            'addressTypes' => $addressTypes,
            'directorData' => $directorData
        ]);
    }

     public function directorsAdd2(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');
        
        $clientModel = new ClientMaster();
        $addressModel = new DirectorAddressModel();

        $clientData = $clientModel->getClientsByMrId($usrMrId);
        $addressData = $addressModel->findAll();

        // Get countries ordered by name
        $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
        // Get address types
        $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();
        // Get director data
        $directorData = $this->directorModel->where('mr_id',$usrMrId)->findAll();

        return view('directorMaster/directorAdd2', [
            'clientData' => $clientData,
            'addressData' => $addressData,
            'countries' => $countries,
            'addressTypes' => $addressTypes,
            'directorData' => $directorData
        ]);
    }

  public function directorSave()
{
    $rules = [
        'dm_nick_name' => 'required',
        'dm_name'      => 'required'
    ];

    $messages = [
        'dm_nick_name' => ['required' => 'The Nick Name is required.'],
        'dm_name'      => ['required' => 'The Name is required.'],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

     $session = session();
     $usrMrId = $session->get('usr_mr_id');
     $clientId = $session->get('selected_client_id');

    $dm_nick_name = $this->request->getPost('dm_nick_name');
    $dm_din = $this->request->getPost('dm_din');
    $dm_pan = $this->request->getPost('dm_pan');

    $errors = [];

    $existingDirector = $this->directorModel->where('mr_id',$usrMrId)->where('dm_nick_name', $dm_nick_name)->first();
    if ($existingDirector) {
        $errors['dm_nick_name'] = 'The Nick Name is already taken. Please choose another one.';
    }

    if (!empty($dm_din)) {
        $existingDIN = $this->directorModel->where('mr_id',$usrMrId)->where('dm_din', $dm_din)->first();
        if ($existingDIN) {
            $errors['dm_din'] = 'The DIN is already used for another director.';
        }
    }

    if (!empty($dm_pan)) {
        $existingPAN = $this->directorModel->where('mr_id',$usrMrId)->where('dm_pan', $dm_pan)->first();
        if ($existingPAN) {
            $errors['dm_pan'] = 'The PAN is already used for another director.';
        }
    }

    if (!empty($errors)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $errors,
        ]);
    }

    
    $cm_id = $this->request->getPost('client_nick_id');
    $cm_id = ($cm_id > 0) ? $cm_id : 0;

    $data = [
        'cm_id'                  => $cm_id,
        'dm_name'                => $this->request->getPost('dm_name'),
        'dm_nick_name'           => $dm_nick_name,
        'dm_din'                 => $dm_din,
        //'dm_dob'                 => $this->request->getPost('dm_dob'),
        'dm_pan'                 => $dm_pan,
        'dm_country_code'        => $this->request->getPost('dm_country_code'),
        'dm_contact_no'          => $this->request->getPost('dm_contact_no'),
        'dm_email'               => $this->request->getPost('dm_email'),
        'dm_aadhar_card'         => $this->request->getPost('dm_aadhar_card'),
        'dm_passport_no'         => $this->request->getPost('dm_passport_no'),
        'dm_resedential_status'  => $this->request->getPost('dm_resedential_status'),
        'dm_nationality'         => $this->request->getPost('dm_nationality'),
        'dm_POI'                 => $this->request->getPost('dm_POI'),
        'dm_language'            => $this->request->getPost('dm_language'),
        'dm_status_dsc'          => $this->request->getPost('dm_status_dsc'),
        'dm_hy_edu'              => $this->request->getPost('dm_hy_edu'),
        'dm_occu'                => $this->request->getPost('dm_occu'),
        'dm_father_name'         => $this->request->getPost('dm_father_name'),
        'dm_mother_name'         => $this->request->getPost('dm_mother_name'),
        'dm_spouse_name'         => $this->request->getPost('dm_spouse_name'),
        'dm_plc_of_birth'        => $this->request->getPost('dm_plc_of_birth'),
        'dm_voter_card'          => $this->request->getPost('dm_voter_card'),
        'dm_boarding'            => $this->request->getPost('dm_boarding'),
        'dm_boarding_name'       => $this->request->getPost('dm_boarding_name'),
        'dm_kyc'                 => $this->request->getPost('dm_kyc'),
        'dm_gender'              => $this->request->getPost('dm_gender'),
        'mr_id'                  => $session->get('usr_mr_id'),
        'created_at'             => date('Y-m-d')
    ];

   

    if ($this->directorModel->insert($data))
     {
        $directorId = $this->directorModel->getInsertID();

       
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Director added successfully!',
           
        ]);
    } else {
        
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Something went wrong. Try again.',
        ]);
    }
}


private function updateOrInsertEkmDirector($din, $data)
{
    $db = \Config\Database::connect();
    $builder = $db->table('ekm_director');

    $existingDirector = $builder->where('ekm_din', $din)->get()->getRowArray();

    $directorRecord = [
        'ekm_din'            => $din,
        'ekm_father_name'    => $data['dm_father_name'] ?? null,
        'ekm_full_name'      => $data['dm_name'] ?? null,
        'ekm_dob'            => $data['dm_dob'] ?? null,
        'ekm_nationality'    => $data['dm_nationality'] ?? null,
        'ekm_present_add'    => null,
        'ekm_permanent_add'  => null,
        'ekm_email'          => $data['dm_email'] ?? null,
        'ekm_pan'            => $data['dm_pan'] ?? null,
        'ekm_resedential_status'   => $data['dm_resedential_status'] ?? null,
        'ekm_status_dsc'            => $data['dm_status_dsc'] ?? null,
        'ekm_comp_asso'      => null,
        'ekm_status'         => 'Active',
        'ekm_date_update'    => date('Y-m-d H:i:s'),
        'ekm_mod_by'         => 'Update'
    ];

    if ($existingDirector) {
        $builder->where('ekm_din', $din)->update($directorRecord);
    } 
}





public function saveDirectorTransactionData() 
{
    $session     = session();
    $validation  = \Config\Services::validation();
    $db          = \Config\Database::connect();

    try {
        // Validation rules
        $rules = [
            'dm_id' => [
                'rules' => 'required|integer|greater_than[0]',
                'errors' => [
                    'required' => 'Director should be selected.',
                    'integer' => 'Invalid director selected.',
                    'greater_than' => 'Invalid director selection. Please choose a valid director.'
                ]
            ],
            'client_nick_id' => [
                'rules' => 'required|integer|greater_than[0]',
                'errors' => [
                    'required' => 'Client should be selected.',
                    'integer' => 'Invalid client selected.',
                    'greater_than' => 'Invalid client selection. Please choose a valid client.'
                ]
            ],
            'dm_app_date' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Appointment date is required.',
                    'valid_date' => 'Please enter a valid appointment date.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $validation->getErrors()
            ]);
        }

        $dmId = $this->request->getPost('dm_id');

        // Check if director exists and fetch DIN
        $director = $db->table('ekm_director_master')
            ->select('dm_din')
            ->where('dm_id', $dmId)
            ->get()
            ->getRow();

        if (!$director) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The selected director does not exist. ID: ' . $dmId
            ]);
        }

        $din = $director->dm_din;

        // Begin transaction
        $db->transStart();

        // Update ekm_director_master (if nickname or father name provided)
        $dmNickName   = $this->request->getPost('dm_nick_name');
        $dmFatherName = $this->request->getPost('dm_father_name');

        $masterUpdateData = [];

        if (!empty($dmNickName)) {
            $masterUpdateData['dm_nick_name'] = $dmNickName;
        }

        if (!empty($dmFatherName)) {
            $masterUpdateData['dm_father_name'] = $dmFatherName;
        }

        if (!empty($masterUpdateData)) {
            $updated = $db->table('ekm_director_master')
                          ->where('dm_id', $dmId)
                          ->update($masterUpdateData);

            if (!$updated) {
                throw new \RuntimeException('Failed to update director master: ' . $db->error()['message']);
            }
        }

        // Insert transaction data
        $data = [
            'dm_id'         => $dmId,
            'mr_id'         => $session->get('usr_mr_id'),
            'cm_id'         => $this->request->getPost('client_nick_id'),
            'dm_app_date'   => $this->request->getPost('dm_app_date'),
            'dm_des_id'     => $this->request->getPost('dm_des_id'),
            'dm_cat_id'     => $this->request->getPost('dm_cat_id'),
            'dm_Capacity'   => $this->request->getPost('dm_Capacity'),
            'dm_chairman'   => $this->request->getPost('dm_chairman'),
            'dm_Period'     => $this->request->getPost('dm_Period'),
            'dm_doc_path'   => $this->request->getPost('dm_doc_path') ?? '',
            'dm_whether_kmp'   => $this->request->getPost('dm_whether_kmp') ?? '',
            'dm_folio_no'   => $this->request->getPost('dm_folio_no') ?? '',
            'dm_folio_prefix'   => $this->request->getPost('dm_folio_prefix') ?? '',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        

        $insertResult = $db->table('ekm_director_qk_txn')->insert($data);

        if (!$insertResult) {
            throw new \RuntimeException('Failed to save transaction: ' . $db->error()['message']);
        }

        $insertId = $db->insertID();

        // Optional: Call upload function (can throw errors too)
        $this->insertUploadDocFile($din);

        // Complete transaction
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Database transaction failed to complete.');
        }

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => 'Director transaction saved successfully!',
            'insertId'  => $insertId
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error saving director transaction: ' . $e->getMessage());

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'A database error occurred: ' . $e->getMessage()
        ]);
    }
}




public function saveDirectorTransactionDataxxxxxxxxxxxxxxxxxxxxxxx()
{
    $validation = \Config\Services::validation();

    // Validation rules
    $rules = [
        'dm_id' => 'required|integer|greater_than[0]',
        'client_nick_id' => 'required|integer|greater_than[0]'
    ];

    $messages = [
        'dm_id' => [
            'required' => 'Please select Director.',
            'integer' => 'Please select a valid Director.',
            'greater_than' => 'Please select a valid Director.'
        ],
        'client_nick_id' => [
            'required' => 'Please select client nick.',
            'integer' => 'Please select a valid client.',
            'greater_than' => 'Please select a valid client.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }



    $file = $this->request->getFile('dm_doc_path');

    $filePath = null;
    $fileName = null;

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $filePath = 'uploads/directorTransactions/';
        $fileName = $file->getRandomName();
        $file->move($filePath, $fileName);
    }

    $data = [
        'dm_id' => $this->request->getPost('dm_id'),
        'dm_app_date' => $this->request->getPost('dm_app_date'),
        'dm_des_id' => $this->request->getPost('dm_des_id'),
        'dm_cat_id' => $this->request->getPost('dm_cat_id'),
        'dm_Capacity' => $this->request->getPost('dm_Capacity'),
        'dm_chairman' => $this->request->getPost('dm_chairman'),
        'dm_Period' => $this->request->getPost('dm_Period'),
        'dm_doc_path' => $filePath . $fileName,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
        'cm_id' => 1
    ];

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_director_qk_txn');

    if (!$builder->insert($data)) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database insertion failed'
        ]);
    }

    return $this->response->setJSON([
        'status' => 'success',
        'message' => 'Director transaction data saved successfully!'
    ]);
}


public function saveDirectorAddress()
{
    $validation = \Config\Services::validation();

    // Validation rules
    $rules = [
        'da_add_type' => 'required|integer',
        'da_add_1' => 'required',
        'da_active_date' => 'required|valid_date',
        'da_set_add_type' => 'required|in_list[home,office,other]',
    ];

    $messages = [
        'da_add_type' => [
            'required' => 'Please select type of address type.',
        ],
        'da_add_1' => [
            'required' => 'Please enter address line 1.',
        ],
        'da_active_date' => [
            'required' => 'Active Date is required.',
            'valid_date' => 'Please enter a valid appointment date.'
        ],
        'da_set_add_type' => [
            'required' => 'Please Select Address Type.',
            'in_list' => 'Please Select Address Type.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    // Prepare data
    $data = [
        'dm_id' => $this->request->getPost('dm_id'),
        'da_add_type' => $this->request->getPost('da_add_type'),
        'da_add_1' => $this->request->getPost('da_add_1'),
        'da_add_2' => $this->request->getPost('da_add_2'),
        'da_add_3' => $this->request->getPost('da_add_3'),
        'da_state' => $this->request->getPost('da_state'),
        'da_pin_code' => $this->request->getPost('da_pin_code'),
        'da_active_date' => $this->request->getPost('da_active_date'),
        'da_set_add_type' => $this->request->getPost('da_set_add_type'),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

   

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_director_Address');
    $builder->insert($data);

    return $this->response->setJSON([
        'status' => 'success',
        'message' => 'Address saved successfully!'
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

public function directorTransactions(){
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();

    $clientData = $clientModel->getClientsByMrId($usrMrId);
    $directorData = $this->directorModel->getDirectorByClientId($clientId); 

    return view('directorMaster/directorTransaction', [
        'clientData' => $clientData,
        'directorData' => $directorData
    ]);
}

public function saveDirectorMoreTransactions()
{

    return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Transaction failed. Please try again.'
            ]);
    $rules = [
        'client_nick_id'  => 'required',
        'director_name'   => 'required',
        'nick_name'       => 'required',
        'email'           => 'required',
        'designation'     => 'required',
        'category'        => 'required',
        'date_of_event'   => 'required',
        'typeOfPerson' => 'required|in_list[Director,KMP]',
    ];

    $messages = [
        'client_nick_id'  => ['required' => 'Client Nick Name is required.'],
        'director_name'   => ['required' => 'The Director Name is required.'],
        'nick_name'       => ['required' => 'Director Nick Name is required.'],
        'email'           => ['required' => 'Email address is required.'],
        'designation'     => ['required' => 'Designation is required.'],
        'category'        => ['required' => 'Category is required.'],
        'date_of_event'   => ['required' => 'Event or Appointment Date is required.'],
        'typeOfPerson'   => ['required' => 'Please select Type. **Director or KMPs.'],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $session = session();

    $data = [
        'cm_id'          => $this->request->getPost('client_nick_id'),
        'dm_name'        => $this->request->getPost('director_name'),
        'dm_nick_name'   => $this->request->getPost('nick_name'),
        'dm_din'         => $this->request->getPost('din_number'),
        'dm_email'       => $this->request->getPost('email'),
        'dm_father_name' => $this->request->getPost('father_name'),
        'mr_id'          => $session->get('usr_mr_id'),
        'created_at'     => date('Y-m-d H:i:s')
    ];

    if ($this->directorModel->insert($data)) {
        $insertedDirectorId = $this->directorModel->insertID();

        $db = \Config\Database::connect();
        $db->transStart(); // Start transaction

        
        $uploadedFiles = [];
        $uploadPath = WRITEPATH . 'uploads/directorTransactions/';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $files = $this->request->getFileMultiple('documents');

// Check if files are uploaded
        if ($files) {
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);
                    $relativePath = 'writable/uploads/directorTransactions/' . $newName;
                    $uploadedFiles[] = $relativePath;
                } else {
                    log_message('error', 'Upload failed: ' . $file->getErrorString());
                }
            }
        }

// If no files were uploaded, set $docPaths to null
        $docPaths = !empty($uploadedFiles) ? implode(',', $uploadedFiles) : null;


        $transactionData = [
            'cm_id'             => $this->request->getPost('client_nick_id'),
            'dm_id'             => $insertedDirectorId,
            'mr_id'             => $session->get('usr_mr_id'),
            'type_of'       => $this->request->getPost('typeOfPerson'),
            'dm_app_date'       => $this->request->getPost('date_of_event'),
            'dm_des_id'         => $this->request->getPost('designation'),
            'dm_cat_id'         => $this->request->getPost('category'),
            'dm_Capacity'       => $this->request->getPost('capacity'),
            'dm_chairman'       => $this->request->getPost('is_chairman'),
            'dm_Period'         => $this->request->getPost('period'),
            'dm_type_of_office' => $this->request->getPost('type_of_office'),
            'dm_type_of_event'  => $this->request->getPost('type_of_event'),
            'dm_reason'         => $this->request->getPost('reason'),
            'dm_date_upto'      => $this->request->getPost('date_upto'),
            'dm_doc_path'       => $docPaths,
            'created_at'        => date('Y-m-d H:i:s'),
            'dm_meeting_id'     => 0,
        ];

        $db->table('ekm_director_qk_txn')->insert($transactionData);
        $db->transComplete(); // End transaction

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Transaction failed. Please try again.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Director and transaction saved successfully.'
        ]);
    } else {
        log_message('error', 'Insert Failed: ' . implode(', ', $this->directorModel->errors()));

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Something went wrong. Try again.',
        ]);
    }
}


public function getDirectorMoreTransactions()
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $this->directorTransactionModel = new DirectorTransactionModel();
    $trxData = $this->directorTransactionModel->getDirectorTrxByMrIdWithoutMeeting($usrMrId);

    return view('directorMaster/directorTransactionPendingList', [
        'trxData' => $trxData
    ]);
}

public function deleteDirectorTransaction($id)
{
    $db = \Config\Database::connect();

    try {
        // Check if record exists
        $builder = $db->table('ekm_director_qk_txn');
        $record = $builder->where('ekm_d_txn_id', $id)->get()->getRow();

        if (!$record) {
            return redirect()->back()->with('error', 'Transaction record not found.');
        }

        // Delete the record
        $builder->where('ekm_d_txn_id', $id)->delete();

        return redirect()->back()->with('success', 'Director transaction deleted successfully.');
    } catch (\Exception $e) {
        log_message('error', 'Error deleting director transaction: ' . $e->getMessage());

        return redirect()->back()->with('error', 'An error occurred while deleting the transaction.');
    }
}




public function saveDirectorMeetings()
{
    $rules = [
    'date_of_board_meeting' => 'required',
    'listCount'             => 'required|integer'
];

$messages = [
    'date_of_board_meeting' => ['required' => 'Date of meeting is required.'],
    'listCount'             => ['required' => 'List count is required.']
];


    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $data = $this->request->getPost();

$data['total_directors'] = !empty($data['total_directors']) ? $data['total_directors'] : 0;
$data['total_kmps'] = !empty($data['total_kmps']) ? $data['total_kmps'] : 0;


    $totalDirectors = (int) $this->request->getPost('total_directors');
    $totalKmps = (int) $this->request->getPost('total_kmps');
    $listCount = (int) $this->request->getPost('listCount');
    $dirCount = (int) $this->request->getPost('dirCount');
    $kmpCount = (int) $this->request->getPost('kmpCount');

    if ($totalDirectors !== $listCount) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => ['listCount' => 'Total number of directors and listed directors do not match.']
        ]);
    }

    if ($totalKmps !== $kmpCount) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => ['listCount' => 'Total number of kmps and listed kmps do not match.']
        ]);
    }

    $session = session();

    $data = [
        'board_date'      => $this->request->getPost('date_of_board_meeting'),
        'egm_date'        => $this->request->getPost('date_of_relevant_egm'),
        'agm_date'        => $this->request->getPost('date_of_relevant_agm'),
        'director_count'  => $totalDirectors,
        'ekm_count'       => $this->request->getPost('total_kmps'), // assuming ekm_count means total_kmps
        'mr_id'           => $session->get('usr_mr_id'),
        'created_at'      => date('Y-m-d H:i:s')
    ];

    // Save to database using model
    $meetingModel = new \App\Models\DirectorMeetingModel();
    $insertId = $meetingModel->insert($data);

    if ($insertId) {

        // Update ekm_director_qk_txn table with the new meeting_id
        $this->db->table('ekm_director_qk_txn')
        ->where('dm_meeting_id', 0)
        ->where('mr_id', $session->get('usr_mr_id'))
        ->update(['dm_meeting_id' => $insertId]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Director meeting saved successfully.',
            'meeting_id' => $insertId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to save meeting. Please try again.'
        ]);
    }
}


public function committeeTransactions()
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();
    $clientData = $clientModel->getClientsByMrId($usrMrId);
    $directorData = $this->directorModel->getDirectorByClientId($clientId);

    // Load committee transactions for current user
    $builder = $this->db->table('committee_transaction ct');
    $builder->select('ct.*, dm.dm_name, dm.dm_nick_name, dm.dm_din, dm.dm_pan, dm.dm_contact_no, dm.dm_email');
    $builder->join('ekm_director_master dm', 'dm.dm_id = ct.director_name', 'left');
    $builder->where('ct.mr_id', $usrMrId);
    $builder->orderBy('ct.board_meeting_date', 'DESC');

    $committeeData = $builder->get()->getResultArray();

    return view('directorMaster/committeeTransactions', [
        'clientData'     => $clientData,
        'directorData'   => $directorData,
        'committeeData'  => $committeeData
    ]);
}


public function saveCommitteeTransactions()
{
    $validation = \Config\Services::validation();

    $rules = [
    'narration_event' => [
        'label' => 'Narration of Event',
        'rules' => 'required|string',
        'errors' => [
            'required' => '{field} is required.',
            'string'   => '{field} must be a valid string.',
        ]
    ],
    'board_meeting_date' => [
        'label' => 'Board Meeting Date',
        'rules' => 'required|valid_date',
        'errors' => [
            'required'    => '{field} is required.',
            'valid_date'  => '{field} must be a valid date.'
        ]
    ],
    'committee_name' => [
        'label' => 'Committee Name',
        'rules' => 'required|string',
        'errors' => [
            'required' => '{field} is required.',
            'string'   => '{field} must be a valid string.'
        ]
    ],
    'director_name' => [
        'label' => 'Director Name',
        'rules' => 'required|string',
        'errors' => [
            'required' => '{field} is required.',
            'string'   => '{field} must be a valid string.'
        ]
    ]
];


    $postData = $this->request->getPost();
    $validation->setRules($rules);

    if (!$validation->run($postData)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $validation->getErrors()
        ]);
    }

    // File upload logic
    $uploadedFiles = [];
    $uploadPath = WRITEPATH . 'uploads/committeeTransactions/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $files = $this->request->getFileMultiple('documents');
    if ($files) {
        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move($uploadPath, $newName);
                $uploadedFiles[] = 'writable/uploads/committeeTransactions/' . $newName;
            }
        }
    }

    $docPaths = !empty($uploadedFiles) ? implode(',', $uploadedFiles) : null;

    $db = \Config\Database::connect();
    $db->transStart();
    $session = session();

    try {
        $data = [
            'mr_id'                   => $session->get('usr_mr_id'),
            'narration_event'        => $postData['narration_event'],
            'board_meeting_date'     => $postData['board_meeting_date'],
            'committee_name'         => $postData['committee_name'],
            'nature_change'          => $postData['nature_change'],
            'effective_date'         => $postData['effective_date'],
            'director_name'          => $postData['director_name'],
            'designation'            => $postData['designation'],
            'financially_literate'   => $postData['financially_literate'],
            'document_path'              => $docPaths,
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s'),
        ];

        $this->committeeTransactionModel->insert($data);
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('DB Transaction Failed');
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Committee transaction data saved successfully.'
        ]);
    } catch (\Exception $e) {
        $db->transRollback();
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Error occurred: ' . $e->getMessage()
        ]);
    }
}

public function checkDirectorNickName()
{
    $nickName = $this->request->getPost('dm_nick_name');
    
    // Check if nickname exists in the database
    $existingDirector = $this->directorModel->where('dm_nick_name', $nickName)->first();

    if ($existingDirector) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'This Nick Name is already taken. Please choose another one.'
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Nick Name is available!'
        ]);
    }
}



public function directorSearch()
{
   session()->remove('selected_client_id');
   return view('directorMaster/directorSearch');
}


public function directorSearchDetails()  
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $input = $this->request->getJSON(true);  

    $din  = trim($input['din'] ?? '');
    $pan  = trim($input['pan'] ?? '');
    $name = trim($input['name'] ?? '');
    $dob  = trim($input['dob'] ?? '');
    
    $nameFilterType     = $input['name_filter_type'] ?? 'anywhere';
    $nameFilterTypeDin  = $input['name_filter_type_din'] ?? 'anywhere';
    $nameFilterTypePan  = $input['name_filter_type_pan'] ?? 'anywhere';

    $model = new DirectorMaster();

    // Begin builder
    $builder = $model->where('mr_id', $usrMrId); // Always apply user scope early

    // DIN filter
    if (!empty($din)) {
        $builder = match ($nameFilterTypeDin) {
            'exact'    => $builder->where('dm_din', $din),
            'start'    => $builder->like('dm_din', $din, 'after'),
            'end'      => $builder->like('dm_din', $din, 'before'),
            default    => $builder->like('dm_din', $din),
        };
    }

    // PAN filter
    if (!empty($pan)) {
        $builder = match ($nameFilterTypePan) {
            'exact'    => $builder->where('dm_pan', $pan),
            'start'    => $builder->like('dm_pan', $pan, 'after'),
            'end'      => $builder->like('dm_pan', $pan, 'before'),
            default    => $builder->like('dm_pan', $pan),
        };
    }

    // Name filter
    if (!empty($name)) {
        $builder = match ($nameFilterType) {
            'exact'    => $builder->where('dm_name', $name),
            'start'    => $builder->like('dm_name', $name, 'after'),
            'end'      => $builder->like('dm_name', $name, 'before'),
            default    => $builder->like('dm_name', $name),
        };
    }

    // DOB filter
    if (!empty($dob)) {
        $builder = $builder->where('dm_dob', $dob);
    }

    // Fetch data
    $data = $builder->findAll();

    return $this->response->setJSON([
        'success' => !empty($data),
        'status'  => !empty($data) ? 'existing' : 'new',
        'message' => !empty($data) ? 'Director(s) found.' : 'No matching director found.',
        'data'    => $data,
    ]);
}



public function edit($id) {
   
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();
    $clientData = $clientModel->getClientsByMrId($usrMrId);
    $directorModel = new \App\Models\DirectorMaster();
    $directorData = $directorModel->find($id);
    $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();


    if (!$directorData) {
        session()->setFlashdata('error', 'Director not found.');
        return redirect()->to(base_url('/directorSearch'));


    }
    // Address Details
    $addressModel = new DirectorAddressModel();

    $addressData = $addressModel->where('dm_id',$id)->findAll();

   
    // Address types
    $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

    return view('directorMaster/directorEdit',[
        'directorData' => $directorData,
        'countries'    => $countries,
        'addressTypes' => $addressTypes,
        'addressData'  => $addressData,
        'clientData'  => $clientData
    ]);
}

public function edit2($id) {
   
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();
    $clientData = $clientModel->getClientsByMrId($usrMrId);
    $directorModel = new \App\Models\DirectorMaster();
    $directorData = $directorModel->find($id);
    $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();


    if (!$directorData) {
        session()->setFlashdata('error', 'Director not found.');
        return redirect()->to(base_url('/directorSearch'));


    }
    // Address Details
    $addressModel = new DirectorAddressModel();

    $addressData = $addressModel->where('dm_id',$id)->findAll();

   
    // Address types
    $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

    return view('directorMaster/directorEdit2',[
        'directorData' => $directorData,
        'countries'    => $countries,
        'addressTypes' => $addressTypes,
        'addressData'  => $addressData,
        'clientData'  => $clientData
    ]);
}



public function directorUpdate()
{
    $request = $this->request;
    $postData = $request->getPost();

    if (!isset($postData['dm_id']) || empty($postData['dm_id'])) {
        return redirect()->back()->with('error', 'Invalid Director ID');
    }

    try {
        $model = new DirectorMaster();

        $updateData = [
            'dm_name'               => $postData['dm_name'] ?? null,
            'dm_nick_name'          => $postData['dm_nick_name'] ?? null,
            'dm_din'                => $postData['dm_din'] ?? null,
            'dm_dob'                => $postData['dm_dob'] ?? null,
            'dm_pan'                => $postData['dm_pan'] ?? null,
            'dm_contact_no'         => $postData['dm_contact_no'] ?? null,
            'dm_country_code'       => $postData['dm_country_code'] ?? null,
            'dm_email'              => $postData['dm_email'] ?? null,
            'dm_aadhar_card'        => $postData['dm_aadhar_card'] ?? null,
            'dm_dl'                 => $postData['dm_dl'] ?? null,
            'dm_voter_card'         => $postData['dm_voter_card'] ?? null,
            'dm_passport_no'        => $postData['dm_passport_no'] ?? null,
            'dm_resedential_status' => $postData['dm_resedential_status'] ?? null,
            'dm_nationality'        => $postData['dm_nationality'] ?? null,
            'dm_POI'                => $postData['dm_POI'] ?? null,
            'dm_language'           => $postData['dm_language'] ?? null,
            'dm_hy_edu'             => $postData['dm_hy_edu'] ?? null,
            'dm_occu'               => $postData['dm_occu'] ?? null,
            'dm_father_name'        => $postData['dm_father_name'] ?? null,
            'dm_mother_name'        => $postData['dm_mother_name'] ?? null,
            'dm_spouse_name'        => $postData['dm_spouse_name'] ?? null,
            'dm_plc_of_birth'       => $postData['dm_plc_of_birth'] ?? null,
            'dm_boarding'           => $postData['dm_boarding'] ?? null,
            'dm_boarding_name'      => $postData['dm_boarding_name'] ?? null,
            'dm_kyc'                => $postData['dm_kyc'] ?? null,
            'dm_gender'             => $postData['dm_gender'] ?? null,
            'dm_status_dsc'          => $postData['dm_status_dsc'] ?? null,
            'updated_at'            => date('Y-m-d H:i:s')
        ];

    
        if (!$model->update($postData['dm_id'], $updateData)) {
            // Get model error messages
            $errors = $model->errors();
            $errorMessage = is_array($errors) ? implode(', ', $errors) : 'Unknown error occurred.';

            return redirect()->back()->with('error', 'Director update failed: ' . $errorMessage);
        }

        // Save address details
        $this->saveAddDetailsApi($request, $postData['dm_id']);

      return redirect()->to('/directorAdd')->with('success', 'Director updated successfully.');



    } catch (\Throwable $e) {
        log_message('error', 'Director update exception: ' . $e->getMessage());

        return redirect()->to('/directorAdd')->with('error', 'Exception occurred: ' . $e->getMessage());
    }
}

public function directorUpdate2()
{
    $request = $this->request;
    $postData = $request->getPost();

    if (!isset($postData['dm_id']) || empty($postData['dm_id'])) {
        return redirect()->back()->with('error', 'Invalid Director ID');
    }

    try {
        $model = new DirectorMaster();

        $updateData = [
            'dm_name'               => $postData['dm_name'] ?? null,
            'dm_nick_name'          => $postData['dm_nick_name'] ?? null,
            'dm_din'                => $postData['dm_din'] ?? null,
            'dm_dob'                => $postData['dm_dob'] ?? null,
            'dm_pan'                => $postData['dm_pan'] ?? null,
            'dm_contact_no'         => $postData['dm_contact_no'] ?? null,
            'dm_email'              => $postData['dm_email'] ?? null,
            'dm_aadhar_card'        => $postData['dm_aadhar_card'] ?? null,
            'dm_dl'                 => $postData['dm_dl'] ?? null,
            'dm_voter_card'         => $postData['dm_voter_card'] ?? null,
            'dm_passport_no'        => $postData['dm_passport_no'] ?? null,
            'dm_resedential_status' => $postData['dm_resedential_status'] ?? null,
            'dm_nationality'        => $postData['dm_nationality'] ?? null,
            'dm_POI'                => $postData['dm_POI'] ?? null,
            'dm_language'           => $postData['dm_language'] ?? null,
            'dm_hy_edu'             => $postData['dm_hy_edu'] ?? null,
            'dm_occu'               => $postData['dm_occu'] ?? null,
            'dm_father_name'        => $postData['dm_father_name'] ?? null,
            'dm_mother_name'        => $postData['dm_mother_name'] ?? null,
            'dm_spouse_name'        => $postData['dm_spouse_name'] ?? null,
            'dm_plc_of_birth'       => $postData['dm_plc_of_birth'] ?? null,
            'dm_boarding'           => $postData['dm_boarding'] ?? null,
            'dm_kyc'                => $postData['dm_kyc'] ?? null,
            'dm_gender'             => $postData['dm_gender'] ?? null,
            'updated_at'            => date('Y-m-d H:i:s')
        ];

        if (!$model->update($postData['dm_id'], $updateData)) {
            // Get model error messages
            $errors = $model->errors();
            $errorMessage = is_array($errors) ? implode(', ', $errors) : 'Unknown error occurred.';

            return redirect()->back()->with('error', 'Director update failed: ' . $errorMessage);
        }

        // Save address details
        $this->saveAddDetailsApi($request, $postData['dm_id']);

      return redirect()->to('/directorAdd2')->with('success', 'Director updated successfully.');



    } catch (\Throwable $e) {
        log_message('error', 'Director update exception: ' . $e->getMessage());

        return redirect()->to('/directorAdd2')->with('error', 'Exception occurred: ' . $e->getMessage());
    }
}




private function saveAddDetailsApi($request, $dmId)
{
    $presentAddress = $request->getPost('dm_address_present');
    $permanentAddress = $request->getPost('dm_address_permanent');

    $db = \Config\Database::connect();
    $builderCountry = $db->table('ekm_country_name_list');
    $builderState = $db->table('ekm_state_name_list');

    // Process Present Address
    $this->processAndSaveAddress($presentAddress, 'present', $dmId, $builderCountry, $builderState);

    // Process Permanent Address
    if ($permanentAddress && $permanentAddress !== $presentAddress) {
        $this->processAndSaveAddress($permanentAddress, 'permanent', $dmId, $builderCountry, $builderState);
    }

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Addresses saved successfully.',
        'dmId'    => $dmId
    ]);
}


private function processAndSaveAddress($fullAddress, $type, $dmId, $builderCountry, $builderState)
{
    // Extract pincode
    preg_match('/\b\d{6}\b/', $fullAddress, $pincodeMatch);
    $pincode = $pincodeMatch[0] ?? null;

    // Extract state code
    $stateCode = null;
    if ($pincode) {
        preg_match('/([A-Z]{2})\s+' . preg_quote($pincode) . '/', $fullAddress, $stateMatch);
        $stateCode = $stateMatch[1] ?? null;
    }

    // Extract country code
    preg_match('/([A-Z]{2,3})\s*$/', $fullAddress, $countryMatch);
    $country = $countryMatch[1] ?? null;

    // Clean address string
    $tempString = $fullAddress;
    foreach ([$country, $stateCode, $pincode] as $part) {
        if (!empty($part)) {
            $tempString = str_replace($part, '', $tempString);
        }
    }

    $tempString = trim(preg_replace('/\s+/', ' ', $tempString));
    $addressParts = explode(' ', $tempString);
    $districtWords = array_slice($addressParts, -3);
    $district = implode(' ', $districtWords);
    $addressOnlyParts = array_slice($addressParts, 0, count($addressParts) - count($districtWords));
    $address = implode(' ', $addressOnlyParts);

    // Lookup country and state names
    $countryName = null;
    if ($country) {
        $countryRow = $builderCountry->where('cnl_name_code', $country)->get()->getRowArray();
        $countryName = $countryRow['cnl_name'] ?? null;
    }

    $stateName = null;
    if ($stateCode) {
        $stateRow = $builderState->where('snl_name_code', $stateCode)->get()->getRowArray();
        $stateName = $stateRow['snl_name'] ?? null;
    }

    // Build insert/update data
    $data = [
        'dm_id'            => $dmId,
        'da_add_type'      => $type === 'present' ? '10' : '12', // You can map these as needed
        'da_add_1'         => $address,
        'da_add_2'         => $district,
        'da_add_3'         => $countryName,
        'da_state'         => $stateName,
        'da_pin_code'      => $pincode,
        'da_active_date'   => date('Y-m-d'),
        'da_set_add_type'  => $type,
        'updated_at'       => date('Y-m-d H:i:s')
    ];

    $model = new \App\Models\ClAdd();
    $existing = $model->where('dm_id', $dmId)->where('da_set_add_type', $type)->first();

    if ($existing) {
        $model->update($existing['da_id'], $data);
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        $model->insert($data);
    }
}


public function directorUpdate3() 
{
    if ($this->request->isAJAX()) {

        $model = new DirectorMaster();

        $data = $this->request->getPost();


        $existing = $model->where('dm_din', $data['dm_din'])->first();

        if ($existing) {
            
            $model->update($existing['dm_id'], $data);

            return $this->response->setJSON([
                'status' => 'success',
                'updated_id' => $existing['dm_id']
            ]);
        } else {
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Director with this DIN not found.'
            ]);
        }
    }

    // Block non-AJAX access
    return $this->response->setStatusCode(403)->setJSON([
        'status' => 'error',
        'message' => 'Invalid access'
    ]);
}















public function saveDirectorAddress1()
{
    $request = $this->request;

    $din = $request->getPost('dm_id');

    // Basic validation
    if (empty($din) || empty($request->getPost('da_add_1')) || empty($request->getPost('da_state')) || empty($request->getPost('da_pin_code'))) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Required fields are missing: Address 1, State, or Pin Code.'
        ]);
    }

    // Prepare insert data
    $data = [
        'dm_id'            => $din,
        'da_add_type'      => $request->getPost('da_add_type'),
        'da_add_1'         => $request->getPost('da_add_1'),
        'da_add_2'         => $request->getPost('da_add_2'),
        'da_add_3'         => $request->getPost('da_add_3'),
        'da_state'         => $request->getPost('da_state'),
        'da_pin_code'      => $request->getPost('da_pin_code'),
        'da_active_date'   => $request->getPost('da_active_date'),
        'da_set_add_type'  => $request->getPost('da_set_add_type'),
        'created_at'       => date('Y-m-d H:i:s'),
        'updated_at'       => date('Y-m-d H:i:s')
    ];

    try {
        $db = \Config\Database::connect();
        $builder = $db->table('ekm_director_address');
        $builder->insert($data);

        return $this->response->setJSON([
            'success' => true,
            'status'  => 'success',
            'message' => 'Address saved successfully!',
            'dmId'    => $din
        ]);
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'status'  => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}


public function saveDirectorAddress3()
{
    $request = $this->request;

    $dm_id = $request->getPost('dm_id');
    $da_id = $request->getPost('da_id');
    $da_add_1 = $request->getPost('da_add_1');
    $da_state = $request->getPost('da_state');
    $da_pin_code = $request->getPost('da_pin_code');

    // Basic validation
    $errors = [];
    if (empty($dm_id)) $errors['dm_id'] = 'Director ID is required.';
    if (empty($da_add_1)) $errors['da_add_1'] = 'Address Line 1 is required.';
    if (empty($da_state)) $errors['da_state'] = 'State is required.';
    if (empty($da_pin_code)) $errors['da_pin_code'] = 'Pin Code is required.';

    if (!empty($errors)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $errors,
            'message' => 'Validation failed. Please correct the errors.'
        ]);
    }

    $data = [
        'dm_id'            => $dm_id,
        'da_add_type'      => $request->getPost('da_add_type'),
        'da_add_1'         => $da_add_1,
        'da_add_2'         => $request->getPost('da_add_2'),
        'da_add_3'         => $request->getPost('da_add_3'),
        'da_state'         => $da_state,
        'da_pin_code'      => $da_pin_code,
        'da_active_date'   => $request->getPost('da_active_date'),
        'da_set_add_type'  => $request->getPost('da_set_add_type'),
        'updated_at'       => date('Y-m-d H:i:s')
    ];

    try {
        $db = \Config\Database::connect();
        $builder = $db->table('ekm_director_address');

        if ($da_id) {
            // Update existing record
            $builder->where('da_id', $da_id)->update($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Address updated successfully!',
                'dmId' => $dm_id,
                'daId' => $da_id
            ]);
        } else {
            // Insert new record
            $data['created_at'] = date('Y-m-d H:i:s');
            $builder->insert($data);
            $last_id = $db->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Address saved successfully!',
                'dmId' => $dm_id,
                'daId' => $last_id
            ]);
        }

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}




public function showDirectorAdd(){
   
     $daId = $this->request->getPost('daId');

    if ($daId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'addressData' => null,  
        ]);
    }

    if (!$daId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Director ID not received.'
        ]);
    }

    $model = new DirectorAddressModel();

    $addressData = $model->where('da_id',$daId)->findAll();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Address Details',
        'data' => $addressData,
    ]);

}


public function showDirectorAdd1(){
   
     $dmId = $this->request->getPost('dmId');

    if ($dmId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'addressData' => null,  
        ]);
    }

    if (!$dmId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Director ID not received.'
        ]);
    }

    $model = new DirectorAddressModel();

    $addressData = $model->where('dm_id',$dmId)->findAll();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Address Details',
        'data' => $addressData,
    ]);

}

public function deleteDirectorAddress()
{
    $daId = $this->request->getPost('daId');

    if (!$daId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid address ID.'
        ]);
    }

    $addressModel = new \App\Models\DirectorAddressModel();

    $address = $addressModel->find($daId);
    if (!$address) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Address not found.'
        ]);
    }

    if ($addressModel->delete($daId)) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Address deleted successfully.',
            'daId' => $address['da_id']
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to delete address.'
        ]);
    }
}



public function deleteDirectorAddress1()
{
    $daId = $this->request->getPost('daId');

    if (!$daId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid address ID.'
        ]);
    }

    $addressModel = new \App\Models\DirectorAddressModel();

    $address = $addressModel->find($daId);
    if (!$address) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Address not found.'
        ]);
    }

    if ($addressModel->delete($daId)) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Address deleted successfully.',
            'dmId' => $address['dm_id']
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to delete address.'
        ]);
    }
}










public function fetchDirectorByDIN()
{
    $request = $this->request->getJSON(true);
    $din = $request['din'];



    try {
        $apiKey = "Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJmcmVzaCI6ZmFsc2UsImlhdCI6MTc0ODkzMjcwMSwianRpIjoiNDBhZjNkYjMtMjZhOS00Njg5LWFlYzItN2EzMDgwOTM2ZGJkIiwidHlwZSI6ImFjY2VzcyIsImlkZW50aXR5IjoiZGV2LnVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsIm5iZiI6MTc0ODkzMjcwMSwiZXhwIjoyMzc5NjUyNzAxLCJlbWFpbCI6InVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsInRlbmFudF9pZCI6Im1haW4iLCJ1c2VyX2NsYWltcyI6eyJzY29wZXMiOlsidXNlciJdfX0.OE6SuVISOqpCdeQAdGerfjnDB4dZ0gsFZL5MF-gSugA";

        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\nAuthorization: $apiKey\r\n",
                'content' => json_encode(['id_number' => $din])
            ]
        ]);

        $response = @file_get_contents("https://kyc-api.surepass.app/api/v1/corporate/din", false, $context);

        if ($response === false) {
            log_message('error', "DIN API failed for $din");
            return $this->response->setJSON(['success' => false, 'message' => 'API call failed.']);
        }

        $result = json_decode($response, true);

        


        if (!isset($result['data'])) {
            log_message('error', "DIN API invalid format for $din");
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid API response.']);
        }

        $data = $result['data'];

        
        $db = \Config\Database::connect();
        $builder = $db->table('ekm_director');

        $existingDirector = $builder->where('ekm_din', $din)->get()->getRowArray();

        $directorRecord = [
            'ekm_din'            => $din,
            'ekm_father_name'    => $data['father_name'] ?? null,
            'ekm_full_name'      => $data['full_name'] ?? null,
            'ekm_dob'            => $data['dob'] ?? null,
            'ekm_nationality'    => $data['nationality'] ?? null,
            'ekm_present_add'    => $data['present_address'] ?? null,
            'ekm_permanent_add'  => $data['permanent_address'] ?? null,
            'ekm_email'          => $data['email'] ?? null,
            'ekm_pan'            => $data['pan'] ?? null,
            'ekm_comp_asso'      => $data['company_association'] ?? null,
            'ekm_status'         => $data['status'] ?? null,
            'ekm_date_update'    => date('Y-m-d H:i:s'),
            'ekm_mod_by'         => 'API'
        ];

        if ($existingDirector) {
            $builder->where('ekm_din', $din)->update($directorRecord);
        } else {
            $builder->insert($directorRecord);
        }

        // Fetch the updated/inserted record
        $savedDirector = $builder->where('ekm_din', $din)->get()->getRowArray();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Director data processed successfully.',
            'data'    => $savedDirector
        ]);
    } catch (\Throwable $e) {
        log_message('error', 'fetchDirectorByDIN error: ' . $e->getMessage());
        return $this->response->setJSON(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    }
}





public function uploadDocFileUpdate()
{
    $request = service('request');
    $session = session();

    $uploadDocType = $request->getPost('uploadDocType');
    $din           = $request->getPost('din'); 
    $mr_id         = $session->get('usr_mr_id');
    $files         = $request->getFiles();

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = FCPATH . 'images/director/';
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
            case 'din_doc':        $builder = $db->table('files_director_din'); break;
            case 'pan_doc':        $builder = $db->table('files_director_pan'); break;
            case 'aadhar_doc':     $builder = $db->table('files_director_aadhar'); break;
            case 'dl_doc':         $builder = $db->table('files_director_dl'); break;
            case 'voter_doc':      $builder = $db->table('files_director_voter'); break;
            case 'poi_doc':        $builder = $db->table('files_director_poi'); break;
            case 'photo_doc':      $builder = $db->table('files_director_photo'); break;
            case 'passport_doc':   $builder = $db->table('files_director_passport'); break;
            case 'copy_of_doc':    $builder = $db->table('files_director_doc'); break;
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

                // Safely generate unique name
                $finalName    = pathinfo($originalName, PATHINFO_FILENAME) . "_{$timestamp}_{$randomStr}." . $extension;
                $file->move($uploadPath, $finalName);

                $relativePath = 'images/director/' . $finalName;

                $docData = [
                    'refference_id' => $din,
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
    $files = $request->getFiles();

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = 'images/director/temp/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $savedFiles = [];

    foreach ($files['uploadDocFile'] as $file) {
        if ($file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getClientName();
            $extension = $file->getClientExtension();
            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
            $shortName = strlen($baseName) > 10 ? substr($baseName, 0, 10) : $baseName;
            $timestamp = time();
            $finalName = $uploadDocType . '_' . $timestamp . '_' . $shortName . '.' . $extension;

            $file->move($uploadPath, $finalName);

            $savedFiles[] = [
                'uploadDocType' => $uploadDocType,
                'file_path' => $uploadPath . $finalName,
                'original_name' => $originalName,
                'upload_date' => date('Y-m-d'),
            ];
        }
    }

    // Merge into session (append if multiple types)
    $existingUploads = $session->get('uploaded_documents') ?? [];

    // Append to existing list
    foreach ($savedFiles as $savedFile) {
        $existingUploads[] = $savedFile;
    }

    // Save updated uploads back into session
    $session->set('uploaded_documents', $existingUploads);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Files uploaded and session saved successfully.',
        'files'   => $existingUploads
    ]);
}


private function insertUploadDocFile($din)
{
    $session = session();
    $mr_id = $session->get('usr_mr_id');
    $files = $session->get('uploaded_documents');

   


    if (empty($files['uploadDocFile']) || empty($files['uploadDocType'])) {
        return; // no error response because this is called internally
    }

    $uploadedFiles = $files['uploadDocFile'];
    $uploadDocType = $files['uploadDocType'];

    if (!is_array($uploadedFiles)) {
        $uploadedFiles = [$uploadedFiles];
    }

    $uploadPath = FCPATH . 'images/director/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $db = \Config\Database::connect();
    switch ($uploadDocType) {
            case 'din_doc':        $builder = $db->table('files_director_din'); break;
            case 'pan_doc':        $builder = $db->table('files_director_pan'); break;
            case 'aadhar_doc':     $builder = $db->table('files_director_aadhar'); break;
            case 'dl_doc':         $builder = $db->table('files_director_dl'); break;
            case 'voter_doc':      $builder = $db->table('files_director_voter'); break;
            case 'poi_doc':        $builder = $db->table('files_director_poi'); break;
            case 'photo_doc':      $builder = $db->table('files_director_photo'); break;
            case 'passport_doc':   $builder = $db->table('files_director_passport'); break;
            case 'copy_of_doc':    $builder = $db->table('files_director_doc'); break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

    foreach ($uploadedFiles as $file) {
        if ($file instanceof \CodeIgniter\HTTP\Files\UploadedFile && $file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getClientName();
            $extension = $file->getClientExtension();
            $timestamp = time();
            $randomStr = bin2hex(random_bytes(4));
            $finalName = pathinfo($originalName, PATHINFO_FILENAME) . "_{$timestamp}_{$randomStr}." . $extension;

            $file->move($uploadPath, $finalName);
            $relativePath = 'images/director/' . $finalName;

            $builder->insert([
                'refference_id' => $din,
                'original_name' => $originalName,
                'file_name'     => $finalName,
                'file_path'     => $relativePath,
                'file_type'     => $file->getClientMimeType(),
                'file_size'     => $file->getSize(),
                'uploaded_by'   => $mr_id,
                'created_at'    => date('Y-m-d H:i:s')
            ]);
        }
    }

    // clear session after saving
    $session->remove('uploaded_documents');
}

public function fetchUploadedFiles()
{
    try {
        $din = $this->request->getPost('din');
        $docType = $this->request->getPost('docType');
        

        if (empty($din)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'DIN is required.'
            ]);
        }

        $db = \Config\Database::connect();
        $builder = null;

        switch ($docType) {
            case 'din_doc':
                $builder = $db->table('files_director_din');
                break;
            case 'pan_doc':
                $builder = $db->table('files_director_pan');
                break;
            case 'aadhar_doc':
                $builder = $db->table('files_director_aadhar');
                break;
            case 'dl_doc':
                $builder = $db->table('files_director_dl');
                break;
            case 'voter_doc':
                $builder = $db->table('files_director_voter');
                break;
            case 'poi_doc':
                $builder = $db->table('files_director_poi');
                break;
            case 'photo_doc':
                $builder = $db->table('files_director_photo');
                break;
            case 'passport_doc':
                $builder = $db->table('files_director_passport');
                break;
            case 'copy_of_doc':
                $builder = $db->table('files_director_doc');
                break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

        // ✅ FIXED: Use get()->getResultArray() instead of findAll()
        $files = $builder->where('refference_id', $din)->get()->getResultArray();

        $fileList = [];
        foreach ($files as $file) {
            $fileList[] = [
                'id'   => $file['id'] ?? '',
                'name' => $file['original_name'] ?? basename($file['file_path']),
                'url'  => base_url($file['file_path']),
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'files'   => $fileList,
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
        $din     = trim($request->getPost('din'));
        $docType = strtolower(trim($request->getPost('docType')));

        // Validate inputs
        if (empty($fileIds) || empty($din) || empty($docType)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required parameters (fileIds, din, docType).'
            ]);
        }

        // Normalize to array
        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }

        // Filter out invalid IDs (non-numeric)
        $fileIds = array_filter($fileIds, 'is_numeric');

        if (empty($fileIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file ID(s) provided.'
            ]);
        }

        // Table mapping
        $tableMap = [
            'din_doc'      => 'files_director_din',
            'pan_doc'      => 'files_director_pan',
            'aadhar_doc'   => 'files_director_aadhar',
            'dl_doc'       => 'files_director_dl',
            'voter_doc'    => 'files_director_voter',
            'poi_doc'      => 'files_director_poi',
            'photo_doc'    => 'files_director_photo',
            'passport_doc' => 'files_director_passport',
            'copy_of_doc' => 'files_director_doc',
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

                // Delete from disk
                if (file_exists($filePath)) {
                    if (!unlink($filePath)) {
                        $errors[] = "Could not delete file from disk: {$filePath}";
                        continue;
                    }
                }

                // Delete DB record
                $builder->where('id', $fileId)->delete();
                $successCount++;

                log_message('info', "Deleted file ID: {$fileId}, DIN: {$din}, Path: {$filePath}");
            } else {
                $errors[] = "File with ID {$fileId} not found for DIN {$din}.";
            }
        }

        // Final response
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

    $fileIds = $request->getPost('fileIds'); // array or single ID
    $din = $request->getPost('din');
    $docType = strtolower($request->getPost('docType'));

}



 public function editDirectorTransaction($id)
    {
        

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

        $directorModel = new DirectorMaster();

        $directorData = $directorModel->where('mr_id',$usrMrId)->findAll();

        $directorTxnModel = new DirectorTransactionModel();

        $directorTxnData  = $directorTxnModel->find($id);


         $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
         
         $addressModel = new DirectorAddressModel();

         $addressData = $addressModel->where('dm_id',$id)->findAll();

         $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

        
        return view('directorMaster/directorTxnEdit', [
            'clientData'   => $clientData,
            'directorData' => $directorData,
            'directorTxnData' => $directorTxnData,
            'countries'      => $countries,
            'addressData'     => $addressData,
            'addressTypes'    => $addressTypes
        ]);
    }



public function updateDirectorTransactionData()  
{
    $session   = session();
    $usrMrId   = $session->get('usr_mr_id');
    $clientId  = $session->get('selected_client_id');
    $db        = \Config\Database::connect();

    try {
        $txnId = $this->request->getPost('ekm_d_txn_id');

        // Validate: transaction ID is required and numeric
        if (empty($txnId) || !is_numeric($txnId)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid transaction ID.'
            ]);
        }

        // Validate: transaction must exist
        $txnExists = $db->table('ekm_director_qk_txn')
                        ->where('ekm_d_txn_id', $txnId)
                        ->countAllResults();

        if ($txnExists == 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The specified transaction record does not exist.'
            ]);
        }

        // Validate: director must exist
        $dmId = $this->request->getPost('dm_id');

        $directorExists = $db->table('ekm_director_master')
                             ->where('dm_id', $dmId)
                             ->countAllResults();

        if ($directorExists == 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The selected director does not exist.'
            ]);
        }

        // Gather POST inputs
        $dmNickName    = $this->request->getPost('dm_nick_name');
        $dmFatherName  = $this->request->getPost('dm_father_name');
        $dmAppDate     = $this->request->getPost('dm_app_date');
        $dmDesId       = $this->request->getPost('dm_des_id');
        $dmCatId       = $this->request->getPost('dm_cat_id');
        $dmCapacity    = $this->request->getPost('dm_Capacity');
        $dmChairman    = $this->request->getPost('dm_chairman');
        $dmPeriod      = $this->request->getPost('dm_Period');
        $dmKMP         = $this->request->getPost('dm_whether_kmp');
        $dmDocPath     = $this->request->getPost('dm_doc_path') ?? '';

        // Begin transaction
        $db->transStart();

        // Update ekm_director_master
        $directorData = [
            'dm_nick_name'   => $dmNickName,
            'dm_father_name' => $dmFatherName
        ];

        $updatedDirector = $db->table('ekm_director_master')
                              ->where('dm_id', $dmId)
                              ->update($directorData);

        if (!$updatedDirector) {
            throw new \RuntimeException('Failed to update director master: ' . $db->error()['message']);
        }

        // Update ekm_director_qk_txn
        $updateData = [
            'dm_id'         => $dmId,
            'mr_id'         => $usrMrId,
            'cm_id'         => $clientId,
            'dm_app_date'   => $dmAppDate,
            'dm_des_id'     => $dmDesId,
            'dm_cat_id'     => $dmCatId,
            'dm_Capacity'   => $dmCapacity,
            'dm_chairman'   => $dmChairman,
            'dm_Period'     => $dmPeriod,
            'dm_doc_path'   => $dmDocPath,
            'dm_whether_kmp'   => $dmKMP,
            'dm_folio_no'   => $this->request->getPost('dm_folio_no') ?? '',
            'dm_folio_prefix'   => $this->request->getPost('dm_folio_prefix') ?? '',
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        



        $updatedTxn = $db->table('ekm_director_qk_txn')
                         ->where('ekm_d_txn_id', $txnId)
                         ->update($updateData);

        if (!$updatedTxn) {
            throw new \RuntimeException('Failed to update director transaction: ' . $db->error()['message']);
        }

        // Commit both updates
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaction failed to complete.');
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Director transaction updated successfully!'
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error updating director transaction: ' . $e->getMessage());

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'A database error occurred: ' . $e->getMessage()
        ]);
    }
}

public function importShareholder()
{
    if ($this->request->isAJAX()) {
        $data = $this->request->getJSON(true);
        $shmId = $data['shm_id'] ?? null;

        if (!$shmId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No ID provided']);
        }

        // Perform your import logic here
        // Example: fetch shareholder, copy data to director table, etc.

        return $this->response->setJSON(['status' => 'success', 'message' => 'Imported']);
    }

    return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
}



 public function directorImportData($id){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');
        $clientModel = new ClientMaster();
        $addressModel = new DirectorAddressModel();
        $clientData = $clientModel->getClientsByMrId($usrMrId);
        $addressData = $addressModel->findAll();
        $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
    
        $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();
        
        $directorData = $this->directorModel->where('mr_id',$usrMrId)->findAll();

        $shareholderModel = new ShareholderMasterModel();

        $shareholderData = $shareholderModel->find($id);

        $shareholderDataAll = $shareholderModel->where('mr_id',$usrMrId)->findAll();

       



        return view('directorMaster/directorAdd', [
            'clientData' => $clientData,
            'addressData' => $addressData,
            'countries' => $countries,
            'addressTypes' => $addressTypes,
            'directorData' => $directorData,
            'shareholderData' => $shareholderData,
            'shareholderDataAll' => $shareholderDataAll
        ]);

 }

public function getDirectorById()
{
    $dm_id = $this->request->getPost('dm_id');

    $director = $this->db->table('ekm_director_master')
                         ->where('dm_id', $dm_id)
                         ->get()
                         ->getRowArray();

    // Get all addresses, not just one
    $directorAddress = $this->db->table('ekm_director_address')
                                ->where('dm_id', $dm_id)
                                ->get()
                                ->getResultArray();

    if ($director) {
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $director,
            'address' => $directorAddress
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Director not found'
        ]);
    }
}



public function SearchClientToDirector()
{
    $request = service('request');

    // Get JSON input
    $input = $request->getJSON(true);
    $clientId = $input['clientId'] ?? null;

    if (empty($clientId)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID is required.'
        ]);
    }

    $db = \Config\Database::connect();
    
    $builder = $db->table('ekm_director_master');

    $directors = $builder->select('*')
                         ->where('cm_id', $clientId)
                         ->orderBy('dm_id', 'DESC')
                         ->get()
                         ->getResultArray();

    if (empty($directors)) {
        return $this->response->setJSON([
            'success' => true,
            'data'    => []
        ]);
    }

    return $this->response->setJSON([
        'success' => true,
        'data'    => $directors
    ]);
}





























}
