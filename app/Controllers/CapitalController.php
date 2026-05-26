<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Controllers\BaseController;
use App\Models\ClientMaster;
use App\Models\CapitalMaster;
use App\Models\ClientCapitalDetailsModel;
use App\Models\ClientAuthCapitalModel;
use App\Models\ClientPaidCapitalModel;
use App\Models\CapitalClassModel;
use App\Models\ClientIssuedCapitalModel;
use App\Models\ClientSubscribedCapitalModel;
use App\Models\ClientAllottedCapitalModel;


class CapitalController extends BaseController
{
    protected $clientModel;
    protected $capitalModel;
    protected $clientCapitalModel;
    protected $clientAuthCapitalModel;
    protected $clientPaidCapitalModel;
    protected $capitalClassModel;
    protected $clientIssuedCapitalModel;
    protected $clientSubscribedCapitalModel;
    protected $clientAllottedCapitalModel;

    public function __construct()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }
        
        $this->clientModel = new ClientMaster();
        $this->capitalModel = new CapitalMaster();
        $this->clientCapitalModel = new ClientCapitalDetailsModel();
        $this->clientAuthCapitalModel = new ClientAuthCapitalModel();
        $this->clientPaidCapitalModel = new ClientPaidCapitalModel();
        $this->capitalClassModel = new capitalClassModel();
        $this->clientIssuedCapitalModel = new clientIssuedCapitalModel();
        $this->clientSubscribedCapitalModel = new clientSubscribedCapitalModel();
        $this->clientAllottedCapitalModel = new clientAllottedCapitalModel();
    }

    public function capitalList()
    {
        $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $session_class_screen_count = $session->get('session_class_screen_count');
    if($session_class_screen_count==0){
        $session->set('session_class_screen_count', 1);
    }else{
        $session->set([
        'session_class_client_id' => 0,
        'session_class_client_name' => 0,
        'session_class_type_id' => 0,
        'session_class_screen_count' => 0,
        ]);
    }

        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $clientCapitalData = $this->clientCapitalModel->getWithCapitalInfoByClientId($clientId);
        $clientCapitalTypeGroupData = $this->clientCapitalModel->getWithCapitalInfoByClientIdGroupByType($clientId);
        $clientAuthCapitalData = $this->clientAuthCapitalModel->getClientAuthCapitalByCmId($clientId);
        $clientIssuedCapitalData = $this->clientIssuedCapitalModel->getClientIssuedCapitalByCmId($clientId);
        $clientSubscribedCapitalData = $this->clientSubscribedCapitalModel->getClientSubscribedCapitalByCmId($clientId);
        $clientAllottedCapitalData = $this->clientAllottedCapitalModel->getClientAllottedCapitalByCmId($clientId);
        $clientPaidCapitalData = $this->clientPaidCapitalModel->getClientPaidCapitalByCmId($clientId);
          
         
        
        $capitalData = $this->capitalModel
        ->whereIn('cm_id', [0, $clientId])
        ->findAll();

        $capitalClassData = $this->capitalClassModel
        ->whereIn('cm_id', [0, $clientId])
        ->findAll();

       $db = \Config\Database::connect();
       $builder = $db->table('ekm_roc_capital_master');

       $apiCapitalData = $builder->where('cm_id', $clientId)->where('mr_id', $usrMrId)->get()->getRowArray();
       if ($apiCapitalData) {
        $authCapital = $apiCapitalData['roc_auth_capital'];
        
        $paidCapital = $apiCapitalData['roc_paid_capital'];
    } else {
        $authCapital = '';
        $paidCapital = '';
    }





        return view('capitalMaster/capitalList', [
            'clientData' => $clientData,
            'capitalData' => $capitalData,
            'clientCapitalData' => $clientCapitalData,
            'clientAuthCapitalData' => $clientAuthCapitalData,
            'clientIssuedCapitalData' => $clientIssuedCapitalData,
            'clientSubscribedCapitalData' => $clientSubscribedCapitalData,
            'clientAllottedCapitalData' => $clientAllottedCapitalData,
            'clientPaidCapitalData' => $clientPaidCapitalData,
            'capitalClassData' => $capitalClassData,
            'clientCapitalTypeGroupData' => $clientCapitalTypeGroupData,
            'authCapital'   => $authCapital,
            'paidCapital'   => $paidCapital
 
        ]);
    }

    public function clientCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required|numeric',
        'cp_id' => 'required|numeric',
        'cp_cap_class' => 'required|numeric', // Only allow these values
        'cp_cap_rate' => 'required|numeric',
    ];
    
    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name is required.',
            'numeric' => 'Client Nick Name must be a number.'
        ],
        'cp_id' => [
            'required' => 'Capital type selection is required.',
            'numeric' => 'Capital type must be a number.'
        ],
        'cp_cap_class' => [
            'required' => 'Capital type class is required.',
            'numeric' => 'Client Nick Name must be a number.'
        ],
        'cp_cap_rate' => [
            'required' => 'Capital type rate is required.',
            'numeric' => 'Capital rate must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }


    $insertedId = $this->request->getPost('cp_cap_class');
    if($this->request->getPost('cp_cap_class')==99999){

        $session = session();
        $session_class_client_name = $session->get('session_class_client_name');

         $data = [
        'cp_id' => $this->request->getPost('cp_id'),
        'cp_cl_name' => $session_class_client_name,
        'cm_id' => $this->request->getPost('client_nick_id'),
        'created_by' => $session->get('usr_mr_id'),
    ];

    $insertedId = $this->capitalClassModel->insert($data);

    if ($insertedId>0) {
        $insertedId = $insertedId;
        $session->set([
        'session_class_client_id' => 0,
        'session_class_client_name' => 0,
        'session_class_type_id' => 0,
        'session_class_screen_count' => 0
        ]);
    }else{
        $insertedId = 0;
    }
    }

    
    
    $validData = $this->validator->getValidated();
    $session = session();
    
    // Prepare data for insertion
    $capitalData = [
        'cp_id' => $validData['cp_id'],
        'cp_cap_class' => $insertedId,
        'cp_cap_rate' => $validData['cp_cap_rate'],
        'mr_id' => $session->get('usr_mr_id'),
        'cm_id' => $validData['client_nick_id']
    ];

    
    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientCapitalModel
            ->where('cp_id', $capitalData['cp_id'])
            ->where('cp_cap_class', $capitalData['cp_cap_class'])
            ->where('cm_id', $capitalData['cm_id'])
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'cp_id' => 'Capital type already exists with this class for client',
                    'cp_cap_class' => 'Duplicate configuration detected'
                ]
            ]);
        }


        $saved = $this->clientCapitalModel->insert($capitalData);

        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Capital details saved successfully',
                'insert_id' => $this->clientCapitalModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function clientAuthCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required',
        'auth_cap_type' => 'required',
        'auth_cap_class' => 'required|numeric',
        'auth_no_shares' => 'required|numeric',
        'auth_cap_amount' => 'required',
        'auth_cap_distin_from' => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'auth_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'auth_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric' => 'Capital class must be a number.'
        ],
        'auth_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric' => 'No. of shares must be a number.'
        ],
        'auth_cap_amount' => [
            'required' => 'Amount of Capital is required.',
            'numeric' => 'Amount of capital must be a number.'
        ],
        'auth_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric' => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    // Prepare data for insertion
    $authCapitalData = [
        'cm_id' => $this->request->getPost('client_nick_id'),
        'auth_cap_type' => $validData['auth_cap_type'],
        'auth_cap_class' => $validData['auth_cap_class'],
        'auth_no_shares' => $validData['auth_no_shares'],
        'auth_cap_amount' => $validData['auth_cap_amount'],
        'auth_cap_distin_from' => $validData['auth_cap_distin_from'],
        'auth_cap_distin_to' => $this->request->getPost('auth_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];

    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientAuthCapitalModel
            ->where('auth_cap_type', $validData['auth_cap_type'])
            ->where('auth_cap_class', $validData['auth_cap_class'])
            ->where('cm_id', $this->request->getPost('client_nick_id'))
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'auth_cap_type' => 'Capital type already exists with this class for client',
                    'auth_cap_class' => 'Duplicate configuration detected'
                ]
                
            ]);
        }


        $saved = $this->clientAuthCapitalModel->insert($authCapitalData);

       $clientModel = new ClientMaster(); 
       $clientId = $session->get('selected_client_id');

       $clientDataDB = [
        'cm_having_share' => '0'
       ];

       $clientModel->update($clientId, $clientDataDB);




        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Autherized capital details saved successfully',
                'insert_id' => $this->clientCapitalModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save autherized capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function clientAuthCapitalUpdate()
{
    $rules = [
        'client_nick_id'         => 'required',
        'auth_cap_type'          => 'required',
        'auth_cap_class'         => 'required|numeric',
        'auth_no_shares'         => 'required|numeric',
        'auth_cap_amount'        => 'required',
        'auth_cap_distin_from'   => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'auth_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'auth_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric'  => 'Capital class must be a number.'
        ],
        'auth_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric'  => 'No. of shares must be a number.'
        ],
        'auth_cap_amount' => [
            'required' => 'Amount of Capital is required.',
            
        ],
        'auth_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric'  => 'Distinctive No. From must be a number.'
        ],
    ];

    // Validation check
    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validated = $this->validator->getValidated();
    $session   = session();
    $id        = $this->request->getPost('auth_cap_id');

    if (empty($id)) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Authorized Capital ID is missing.'
        ]);
    }

    // Prepare update data
    $updateData = [
        'cm_id'               => $validated['client_nick_id'],
        'auth_cap_type'       => $validated['auth_cap_type'],
        'auth_cap_class'      => $validated['auth_cap_class'],
        'auth_no_shares'      => $validated['auth_no_shares'],
        'auth_cap_amount'     => $validated['auth_cap_amount'],
        'auth_cap_distin_from'=> $validated['auth_cap_distin_from'],
        'auth_cap_distin_to'  => $this->request->getPost('auth_cap_distin_to'),
        'updated_by'          => $session->get('usr_mr_id'),
        'updated_at'          => date('Y-m-d H:i:s')
    ];

    try {
        $updated = $this->clientAuthCapitalModel->update($id, $updateData);

        if ($updated) {
            return $this->response->setJSON([
                'status'   => 'success',
                'message'  => 'Authorized capital details updated successfully',
                'record_id'=> $id
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'No changes detected or update failed.'
            ]);
        }

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}




















public function clientIssuedCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required',
        'issued_cap_type' => 'required',
        'issued_cap_class' => 'required|numeric',
        'issued_no_shares' => 'required|numeric',
        'issued_cap_amount' => 'required|numeric',
        'issued_cap_distin_from' => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'issued_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'issued_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric' => 'Capital class must be a number.'
        ],
        'issued_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric' => 'No. of shares must be a number.'
        ],
        'issued_cap_amount' => [
            'required' => 'Amount of Capital is required.',
            'numeric' => 'Amount of capital must be a number.'
        ],
        'issued_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric' => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    $rate = $this->request->getPost('capRate');
    $noOfShares = $validData['issued_no_shares'];
    $total = (float) $rate * (float) $noOfShares;

    // Prepare data for insertion
    $issuedCapitalData = [
        'cm_id' => $this->request->getPost('client_nick_id'),
        'issued_cap_type' => $validData['issued_cap_type'],
        'issued_cap_class' => $validData['issued_cap_class'],
        'issued_no_shares' => $validData['issued_no_shares'],
        'issued_cap_amount' => $total,//$validData['issued_cap_amount'],
        'issued_cap_distin_from' => $validData['issued_cap_distin_from'],
        'issued_cap_distin_to' => $this->request->getPost('issued_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];

    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientIssuedCapitalModel
            ->where('issued_cap_type', $issuedCapitalData['issued_cap_type'])
            ->where('issued_cap_class', $issuedCapitalData['issued_cap_class'])
            ->where('cm_id', $issuedCapitalData['cm_id'])
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'cp_id' => 'Capital type already exists with this class for client',
                    'cp_cap_class' => 'Duplicate configuration detected'
                ]
            ]);
        }


        $saved = $this->clientIssuedCapitalModel->insert($issuedCapitalData);

        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Issued capital details saved successfully',
                'insert_id' => $this->clientCapitalModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save issued capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}

public function clientSubscribedCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required',
        'subscribed_cap_type' => 'required',
        'subscribed_cap_class' => 'required|numeric',
        'subscribed_no_shares' => 'required|numeric',
        'subscribed_cap_amount' => 'required|numeric',
        'subscribed_cap_distin_from' => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'subscribed_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'subscribed_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric' => 'Capital class must be a number.'
        ],
        'subscribed_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric' => 'No. of shares must be a number.'
        ],
        'subscribed_cap_amount' => [
            'required' => 'Amount of Capital is required.',
            'numeric' => 'Amount of capital must be a number.'
        ],
        'subscribed_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric' => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    $rate = $this->request->getPost('capRate');
    $noOfShares = $validData['subscribed_no_shares'];
    $total = (float) $rate * (float) $noOfShares;

    // Prepare data for insertion
    $capitalData = [
        'cm_id' => $this->request->getPost('client_nick_id'),
        'subscribed_cap_type' => $validData['subscribed_cap_type'],
        'subscribed_cap_class' => $validData['subscribed_cap_class'],
        'subscribed_no_shares' => $validData['subscribed_no_shares'],
        'subscribed_cap_amount' => $total,//$validData['subscribed_cap_amount'],
        'subscribed_cap_distin_from' => $validData['subscribed_cap_distin_from'],
        'subscribed_cap_distin_to' => $this->request->getPost('subscribed_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];

    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientSubscribedCapitalModel
            ->where('subscribed_cap_type', $capitalData['subscribed_cap_type'])
            ->where('subscribed_cap_class', $capitalData['subscribed_cap_class'])
            ->where('cm_id', $capitalData['cm_id'])
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'cp_id' => 'Capital type already exists with this class for client',
                    'cp_cap_class' => 'Duplicate configuration detected'
                ]
            ]);
        }

        $saved = $this->clientSubscribedCapitalModel->insert($capitalData);

        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Subscribed capital details saved successfully',
                'insert_id' => $this->clientCapitalModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save subscribed capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}


public function clientAllottedCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required',
        'allotted_cap_type' => 'required',
        'allotted_cap_class' => 'required|numeric',
        'allotted_no_shares' => 'required|numeric',
        'allotted_cap_amount' => 'required|numeric',
        'allotted_cap_distin_from' => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'allotted_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'allotted_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric' => 'Capital class must be a number.'
        ],
        'allotted_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric' => 'No. of shares must be a number.'
        ],
        'allotted_cap_amount' => [
            'required' => 'Amount of Capital is required.',
            'numeric' => 'Amount of capital must be a number.'
        ],
        'allotted_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric' => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    $rate = $this->request->getPost('capRate');
    $noOfShares = $validData['allotted_no_shares'];
    $total = (float) $rate * (float) $noOfShares;

    // Prepare data for insertion
    $capitalData = [
        'cm_id' => $this->request->getPost('client_nick_id'),
        'allotted_cap_type' => $validData['allotted_cap_type'],
        'allotted_cap_class' => $validData['allotted_cap_class'],
        'allotted_no_shares' => $validData['allotted_no_shares'],
        'allotted_cap_amount' => $total,//$validData['allotted_cap_amount'],
        'allotted_cap_distin_from' => $validData['allotted_cap_distin_from'],
        'allotted_cap_distin_to' => $this->request->getPost('allotted_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];

    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientAllottedCapitalModel
            ->where('allotted_cap_type', $capitalData['allotted_cap_type'])
            ->where('allotted_cap_class', $capitalData['allotted_cap_class'])
            ->where('cm_id', $capitalData['cm_id'])
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'cp_id' => 'Capital type already exists with this class for client',
                    'cp_cap_class' => 'Duplicate configuration detected'
                ]
            ]);
        }

        $saved = $this->clientAllottedCapitalModel->insert($capitalData);

        if ($saved) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Allotted capital details saved successfully',
                'insert_id' => $this->clientCapitalModel->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save allotted capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}

public function clientPaidCapitalSave()
{
    $rules = [
        'client_nick_id' => 'required',
        'paid_cap_type' => 'required',
        'paid_cap_class' => 'required|numeric',
        'paid_no_shares' => 'required|numeric',
        'paid_cap_amount' => 'required',
        'paid_cap_distin_from' => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => [
            'required' => 'Client Nick Name Selection is required.',
        ],
        'paid_cap_type' => [
            'required' => 'Type of share capital selection is required.',
        ],
        'paid_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric' => 'Capital class must be a number.'
        ],
        'paid_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric' => 'No. of shares must be a number.'
        ],
        'paid_cap_amount' => [
            'required' => 'Amount of Capital is required.',
           
        ],
        'paid_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric' => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session = session();

    $rate = $this->request->getPost('capRate');
    $noOfShares = $validData['paid_no_shares'];
    $total = (float) $rate * (float) $noOfShares;

    // Prepare data for insertion
    $capitalData = [
        'cm_id' => $this->request->getPost('client_nick_id'),
        'paid_cap_type' => $validData['paid_cap_type'],
        'paid_cap_class' => $validData['paid_cap_class'],
        'paid_no_shares' => $validData['paid_no_shares'],
        'paid_cap_amount' => $total,//$validData['paid_cap_amount'],
        'paid_cap_distin_from' => $validData['paid_cap_distin_from'],
        'paid_cap_distin_to' => $this->request->getPost('paid_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];

    try {

        // Check if record already exists with these parameters
        $existingRecord = $this->clientPaidCapitalModel
            ->where('paid_cap_type', $capitalData['paid_cap_type'])
            ->where('paid_cap_class', $capitalData['paid_cap_class'])
            ->where('cm_id', $capitalData['cm_id'])
            ->first();

        if ($existingRecord) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This capital configuration already exists for this client',
                'errors' => [
                    'cp_id' => 'Capital type already exists with this class for client',
                    'cp_cap_class' => 'Duplicate configuration detected'
                ]
            ]);
        }
        

        // Check record in Auth Capital Table
$existingRecord2 = $this->clientAuthCapitalModel
    ->where('auth_cap_type', $capitalData['paid_cap_type'])
    ->where('auth_cap_class', $capitalData['paid_cap_class'])
    ->where('cm_id', $capitalData['cm_id'])
    ->first();

if ($existingRecord2) {
    // Check if paid shares are more than authorized shares
    if ($capitalData['paid_no_shares'] > $existingRecord2['auth_no_shares']) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Validation failed: Paid shares exceed authorized shares limit',
            'errors' => [
                'cp_id' => sprintf(
                    'Paid shares (%d) cannot exceed authorized shares limit (%d)',
                    $capitalData['paid_no_shares'],
                    $existingRecord2['auth_no_shares']
                ),
                'cp_cap_class' => sprintf(
                    'Maximum allowed paid shares: %d (currently authorized: %d shares)',
                    $existingRecord2['auth_no_shares'],
                    $existingRecord2['auth_no_shares']
                )
            ]
        ]);
    }
    // Continue with other logic if validation passes
}


        $saved = $this->clientPaidCapitalModel->insert($capitalData);

        if ($saved) {

            $insertId = $this->clientPaidCapitalModel->getInsertID();

            //save in capital issued table
            $issuedCapitalData = [
                'paid_cap_id' => $insertId,
        'cm_id' => $this->request->getPost('client_nick_id'),
        'issued_cap_type' => $validData['paid_cap_type'],
        'issued_cap_class' => $validData['paid_cap_class'],
        'issued_no_shares' => $validData['paid_no_shares'],
        'issued_cap_amount' => $total,//$validData['issued_cap_amount'],
        'issued_cap_distin_from' => $validData['paid_cap_distin_from'],
        'issued_cap_distin_to' => $this->request->getPost('paid_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];
            $saveIssued = $this->clientIssuedCapitalModel->insert($issuedCapitalData);

            //saved in subscribed table
            $subscribedData = [
                'paid_cap_id' => $insertId,
        'cm_id' => $this->request->getPost('client_nick_id'),
        'subscribed_cap_type' => $validData['paid_cap_type'],
        'subscribed_cap_class' => $validData['paid_cap_class'],
        'subscribed_no_shares' => $validData['paid_no_shares'],
        'subscribed_cap_amount' => $total,//$validData['paid_cap_amount'],
        'subscribed_cap_distin_from' => $validData['paid_cap_distin_from'],
        'subscribed_cap_distin_to' => $this->request->getPost('paid_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];
    $saveSubscribed = $this->clientSubscribedCapitalModel->insert($subscribedData);

    //save in allotted table
    $capitalData = [
        'paid_cap_id' => $insertId,
        'cm_id' => $this->request->getPost('client_nick_id'),
        'allotted_cap_type' => $validData['paid_cap_type'],
        'allotted_cap_class' => $validData['paid_cap_class'],
        'allotted_no_shares' => $validData['paid_no_shares'],
        'allotted_cap_amount' => $total,//$validData['paid_cap_amount'],
        'allotted_cap_distin_from' => $validData['paid_cap_distin_from'],
        'allotted_cap_distin_to' => $this->request->getPost('paid_cap_distin_to'),
        'created_by' => $session->get('usr_mr_id'),
        'created_at' => DATE('Y-m-d H:i:s')
    ];
    $saveAllotted = $this->clientAllottedCapitalModel->insert($capitalData);


            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Paid capital details saved successfully',
                'insert_id' => $insertId
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save paid capital details'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}






public function clientPaidCapitalUpdate()
{
    $rules = [
        'client_nick_id'        => 'required',
        'paid_cap_type'         => 'required',
        'paid_cap_class'        => 'required|numeric',
        'paid_no_shares'        => 'required|numeric',
        'paid_cap_amount'       => 'required',
        'paid_cap_distin_from'  => 'required|numeric',
    ];

    $messages = [
        'client_nick_id' => ['required' => 'Client Nick Name Selection is required.'],
        'paid_cap_type'  => ['required' => 'Type of share capital selection is required.'],
        'paid_cap_class' => [
            'required' => 'Class of share capital selection is required.',
            'numeric'  => 'Capital class must be a number.'
        ],
        'paid_no_shares' => [
            'required' => 'No. of shares is required.',
            'numeric'  => 'No. of shares must be a number.'
        ],
        'paid_cap_amount' => [
            'required' => 'Amount of Capital is required.',
           
        ],
        'paid_cap_distin_from' => [
            'required' => 'Distinctive No. From is required.',
            'numeric'  => 'Distinctive No. From must be a number.'
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $validData = $this->validator->getValidated();
    $session   = session();

    $id         = $this->request->getPost('paid_cap_id');
    $rate       = $this->request->getPost('capRate');
    $noOfShares = $validData['paid_no_shares'];
    $total      = (float) $rate * (float) $noOfShares;

    $capitalData = [
        'cm_id'               => $validData['client_nick_id'],
        'paid_cap_type'       => $validData['paid_cap_type'],
        'paid_cap_class'      => $validData['paid_cap_class'],
        'paid_no_shares'      => $validData['paid_no_shares'],
        'paid_cap_amount'     => $total,
        'paid_cap_distin_from'=> $validData['paid_cap_distin_from'],
        'paid_cap_distin_to'  => $this->request->getPost('paid_cap_distin_to'),
        'created_by'          => $session->get('usr_mr_id'),
        'created_at'          => date('Y-m-d H:i:s'),
    ];

    // Check for duplicates in paid capital table (excluding current record)
    $existingRecord = $this->clientPaidCapitalModel
        ->where('paid_cap_type', $capitalData['paid_cap_type'])
        ->where('paid_cap_class', $capitalData['paid_cap_class'])
        ->where('cm_id', $capitalData['cm_id'])
        ->where('clt_paid_cap_id !=', $id)
        ->first();

    if ($existingRecord) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'This capital configuration already exists for this client',
            'errors'  => [
                'cp_id'        => 'Capital type already exists with this class for client',
                'cp_cap_class' => 'Duplicate configuration detected'
            ]
        ]);
    }

    // Validate against Authorized Capital
    $authRecord = $this->clientAuthCapitalModel
        ->where('auth_cap_type', $capitalData['paid_cap_type'])
        ->where('auth_cap_class', $capitalData['paid_cap_class'])
        ->where('cm_id', $capitalData['cm_id'])
        ->first();

    if ($authRecord && $capitalData['paid_no_shares'] > $authRecord['auth_no_shares']) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Validation failed: Paid shares exceed authorized shares limit',
            'errors'  => [
                'cp_id'        => sprintf('Paid shares (%d) exceed authorized limit (%d)', $capitalData['paid_no_shares'], $authRecord['auth_no_shares']),
                'cp_cap_class' => sprintf('Maximum allowed: %d authorized shares', $authRecord['auth_no_shares']),
            ]
        ]);
    }

    $db = \Config\Database::connect();
    $db->transStart();

    // Update Paid Capital
    $this->clientPaidCapitalModel->update($id, $capitalData);

    // Prepare related data (same ID for all)
    $issuedCapitalData = [
        'paid_cap_id'            => $id,
        'cm_id'                  => $capitalData['cm_id'],
        'issued_cap_type'        => $capitalData['paid_cap_type'],
        'issued_cap_class'       => $capitalData['paid_cap_class'],
        'issued_no_shares'       => $capitalData['paid_no_shares'],
        'issued_cap_amount'      => $total,
        'issued_cap_distin_from' => $capitalData['paid_cap_distin_from'],
        'issued_cap_distin_to'   => $capitalData['paid_cap_distin_to'],
        'created_by'             => $session->get('usr_mr_id'),
        'created_at'             => date('Y-m-d H:i:s'),
    ];
    $this->clientIssuedCapitalModel->insert($issuedCapitalData);

    $subscribedData = [
        'paid_cap_id'               => $id,
        'cm_id'                     => $capitalData['cm_id'],
        'subscribed_cap_type'       => $capitalData['paid_cap_type'],
        'subscribed_cap_class'      => $capitalData['paid_cap_class'],
        'subscribed_no_shares'      => $capitalData['paid_no_shares'],
        'subscribed_cap_amount'     => $total,
        'subscribed_cap_distin_from'=> $capitalData['paid_cap_distin_from'],
        'subscribed_cap_distin_to'  => $capitalData['paid_cap_distin_to'],
        'created_by'                => $session->get('usr_mr_id'),
        'created_at'                => date('Y-m-d H:i:s'),
    ];
    $this->clientSubscribedCapitalModel->insert($subscribedData);

    $allottedData = [
        'paid_cap_id'              => $id,
        'cm_id'                    => $capitalData['cm_id'],
        'allotted_cap_type'        => $capitalData['paid_cap_type'],
        'allotted_cap_class'       => $capitalData['paid_cap_class'],
        'allotted_no_shares'       => $capitalData['paid_no_shares'],
        'allotted_cap_amount'      => $total,
        'allotted_cap_distin_from' => $capitalData['paid_cap_distin_from'],
        'allotted_cap_distin_to'   => $capitalData['paid_cap_distin_to'],
        'created_by'               => $session->get('usr_mr_id'),
        'created_at'               => date('Y-m-d H:i:s'),
    ];
    $this->clientAllottedCapitalModel->insert($allottedData);

    $db->transComplete();

    if ($db->transStatus() === false) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Transaction failed. Please try again.'
        ]);
    }

    return $this->response->setJSON([
        'status'    => 'success',
        'message'   => 'Paid capital details updated successfully',
        'updated_id'=> $id
    ]);
}





























public function deleteAuthCapital()
{
    $id = $this->request->getPost('id');
    $db = \Config\Database::connect();

    try {
        // First, fetch the cm_id of the record to be deleted
        $record = $this->clientAuthCapitalModel->find($id);

        if (!$record) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Record not found'
            ]);
        }

        $cm_id = $record['cm_id'];

        // Delete the authorized capital entry
        $deleted = $this->clientAuthCapitalModel->delete($id);

        if ($deleted) {
            // Check if any authorized capital entries still exist for the same cm_id
            $count = $db->table('clt_auth_capital')
                        ->where('cm_id', $cm_id)
                        ->countAllResults();

            if ($count == 0) {
                // Update client master table to set cm_having_share to 'No'
                $db->table('ekm_client_master')
                   ->where('cm_id', $cm_id)
                   ->update(['cm_having_share' => '1']);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Authorized capital record deleted successfully'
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


public function deleteIssuedCapital()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->clientIssuedCapitalModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Issued capital record deleted successfully'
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


public function deleteSubscribedCapital()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->clientSubscribedCapitalModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Subscribed capital record deleted successfully'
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


public function deleteAllottedCapital()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->clientAllottedCapitalModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Allotted capital record deleted successfully'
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

public function deletePaidCapital()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->clientPaidCapitalModel->delete($id);
        
        if ($deleted) {

            //delete from issued capital table
            $this->clientIssuedCapitalModel->where('paid_cap_id', $id)->delete();
            //delete from subscribed capital table
            $this->clientSubscribedCapitalModel->where('paid_cap_id', $id)->delete();
            //delete from allotted capital table
            $this->clientAllottedCapitalModel->where('paid_cap_id', $id)->delete();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Paid capital record deleted successfully'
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


public function deleteClientCapital()
{
    $id = $this->request->getPost('id');
    // First check if the record exists in cint_capital_details
        $record = $this->clientCapitalModel->find($id);
        if (!$record) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Capital record not found'
            ]);
        }

    
    try {

        // Check if this ID is referenced in clt_auth_capital
        $isReferenced = $this->clientAuthCapitalModel->where('auth_cap_type', $id)->countAllResults();

        if ($isReferenced > 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Cannot delete - this capital type is referenced in authorized capital records'
            ]);
        }


        // Check if this ID is referenced in clt_paid_capital
        $isReferenced = $this->clientPaidCapitalModel->where('paid_cap_type', $id)->countAllResults();

        if ($isReferenced > 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Cannot delete - this capital type is referenced in paid capital records'
            ]);
        }


        $deleted = $this->clientCapitalModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Capital record deleted successfully'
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


public function addCapitalType()
{
    $session = session();
    $clientId = $session->get('selected_client_id');
    $name = trim($this->request->getPost('name'));

    if (empty($clientId)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Please select client name.'
        ])->setStatusCode(400);
    }

    if (empty($name)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Capital Type name is missing.'
        ])->setStatusCode(400);
    }

    // Use $this->capitalModel instead of undefined $capitalModel
    $existing = $this->capitalModel
        ->where('cm_id', $clientId)
        ->where('cp_name', $name)
        ->first();

    if ($existing) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'This capital type already exists for the selected client.'
        ])->setStatusCode(409); // 409 Conflict
    }

    // Save the new capital type
    $data = [
        'cp_name' => $name,
        'cm_id' => $clientId,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $insertedId = $this->capitalModel->insert($data);

    if ($insertedId) {
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Capital Type added successfully.',
            'newId' => $insertedId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Failed to add Capital Type.'
        ])->setStatusCode(500);
    }
}

public function addCapitalClass()
{
    $session = session();
    $clientId = $session->get('selected_client_id');
    $faceValue = trim($this->request->getPost('name'));
    $cp_id = $this->request->getPost('cp_id');
    $cp_text = $this->request->getPost('cp_text');

    $name = $cp_text.' of Rs. '.$faceValue.'/- Each';

    if (empty($clientId)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Please select client name.'
        ])->setStatusCode(400);
    }

    if (empty($faceValue)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Capital face value is missing.'
        ])->setStatusCode(400);
    }

    if(!$cp_id>0){
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Please select capital type.'
        ])->setStatusCode(400);
    }
    

    // Use $this->capitalModel instead of undefined $capitalModel
    $existing = $this->capitalClassModel
        ->where('cm_id', $clientId)
        ->where('cp_cl_name', $name)
        ->first();

    if ($existing) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'This capital class already exists for the selected client.'
        ])->setStatusCode(409); // 409 Conflict
    }


    $session->set([
        'session_class_client_id' => $clientId,
        'session_class_client_name' => $name,
        'session_class_type_id' => $cp_id,
        'session_class_faceValue' => $faceValue,
        'session_class_name' => $name,
        'session_class_screen_count' => 0,
        ]);
        
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Capital class added successfully.',
            'newId' => 1
        ]);

    $session = session();
    // Save the new capital type
    $data = [
        'cp_id' => $cp_id,
        'cp_cl_name' => $name,
        'cm_id' => $clientId,
        'created_by' => $session->get('usr_mr_id'),
    ];

    $insertedId = $this->capitalClassModel->insert($data);

    if ($insertedId) {
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Capital class added successfully.',
            'newId' => $insertedId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Failed to add Capital class.'
        ])->setStatusCode(500);
    }
}


public function editCapitalClass()
{
    $session = session();
    $clientId = $session->get('selected_client_id');
    $name = trim($this->request->getPost('name'));
    $cp_id = $this->request->getPost('cp_id');
    $cp_cap_class = $this->request->getPost('cp_cap_class');

    if (empty($clientId)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Please select client name.'
        ])->setStatusCode(400);
    }

    if (empty($name)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Capital class name is missing.'
        ])->setStatusCode(400);
    }

    if(!$cp_cap_class>0){
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Please select capital type.'
        ])->setStatusCode(400);
    }

    $updated = $this->capitalClassModel
            ->where('cp_cl_id', $cp_cap_class)
           // ->where('mr_id', $usrMrId)
            ->set(['cp_cl_name' => $name])
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Capital updated successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No records were updated - record may not exist'
            ]);
        }
}

public function getAuthCapitalDistinctFromAndTo()
{
    $cm_id = $this->request->getPost('client_nick_id');
    $capitalType = $this->request->getPost('capitalType');
    $capitalClass = $this->request->getPost('capitalClass');
    $noOfShares = (int)$this->request->getPost('noOfShares');

    $authBuilder = $this->clientAuthCapitalModel->builder();
    $authBuilder->select('MAX(auth_cap_distin_to) as max_auth_to');
    if ($cm_id) $authBuilder->where('cm_id', $cm_id);
    if ($capitalType) $authBuilder->where('auth_cap_type', $capitalType);
    if ($capitalClass) $authBuilder->where('auth_cap_class', $capitalClass);
    $authResult = $authBuilder->get()->getRowArray();
    $maxAuthTo = isset($authResult['max_auth_to']) ? (int)$authResult['max_auth_to'] : 0;

    
    $paidBuilder = $this->clientPaidCapitalModel->builder();
    $paidBuilder->select('MAX(paid_cap_distin_to) as max_paid_to');
    if ($cm_id) $paidBuilder->where('cm_id', $cm_id);
    if ($capitalType) $paidBuilder->where('paid_cap_type', $capitalType);
    if ($capitalClass) $paidBuilder->where('paid_cap_class', $capitalClass);
    $paidResult = $paidBuilder->get()->getRowArray();
    $maxPaidTo = isset($paidResult['max_paid_to']) ? (int)$paidResult['max_paid_to'] : 0;

    if ($noOfShares < $maxPaidTo) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => "Authorized 'To' No of Shares Must Be Greater Than or Equal to Existing Paid 'To' No of Shares ($maxPaidTo).",
            'max_paid_to' => $maxPaidTo,
            'max_auth_to' => $maxAuthTo
        ]);
    }

    $nextFrom = 1;
    $nextTo = $nextFrom + $noOfShares - 1;

    return $this->response->setJSON([
        'status' => 'success',
        'next_from' => str_pad($nextFrom, 6, '0', STR_PAD_LEFT),
        'next_to' => str_pad($nextTo, 6, '0', STR_PAD_LEFT),
        'max_paid_to' => $maxPaidTo,
        'max_auth_to' => $maxAuthTo
    ]);
}


public function getIssuedCapitalDistinctFromAndTo()
{
    $client_nick_id = $this->request->getPost('client_nick_id');
    $capitalType = $this->request->getPost('capitalType');
    $capitalClass = $this->request->getPost('capitalClass');
    
    $builder = $this->clientIssuedCapitalModel->builder();
    
    // Use cm_id instead of client_nick_id
    $builder->select('cm_id, issued_cap_type, issued_cap_class, MAX(issued_cap_distin_to) as max_distin_to');
    $builder->groupBy(['cm_id', 'issued_cap_type', 'issued_cap_class']);
    
    // Update the where clause to use cm_id
    if ($client_nick_id) {
        $builder->where('cm_id', $client_nick_id);
    }
    if ($capitalType) {
        $builder->where('issued_cap_type', $capitalType);
    }
    if ($capitalClass) {
        $builder->where('issued_cap_class', $capitalClass);
    }
    
    $query = $builder->get();
    $results = $query->getResultArray();
    
    // Return as JSON
    return $this->response->setJSON($results);
}

public function getSubscribedCapitalDistinctFromAndTo()
{
    $client_nick_id = $this->request->getPost('client_nick_id');
    $capitalType = $this->request->getPost('capitalType');
    $capitalClass = $this->request->getPost('capitalClass');
    
    $builder = $this->clientSubscribedCapitalModel->builder();
    
    // Use cm_id instead of client_nick_id
    $builder->select('cm_id, subscribed_cap_type, subscribed_cap_class, MAX(subscribed_cap_distin_to) as max_distin_to');
    $builder->groupBy(['cm_id', 'subscribed_cap_type', 'subscribed_cap_class']);
    
    // Update the where clause to use cm_id
    if ($client_nick_id) {
        $builder->where('cm_id', $client_nick_id);
    }
    if ($capitalType) {
        $builder->where('subscribed_cap_type', $capitalType);
    }
    if ($capitalClass) {
        $builder->where('subscribed_cap_class', $capitalClass);
    }
    
    $query = $builder->get();
    $results = $query->getResultArray();
    
    // Return as JSON
    return $this->response->setJSON($results);
}

public function getAllottedCapitalDistinctFromAndTo()
{
    $client_nick_id = $this->request->getPost('client_nick_id');
    $capitalType = $this->request->getPost('capitalType');
    $capitalClass = $this->request->getPost('capitalClass');
    
    $builder = $this->clientAllottedCapitalModel->builder();
    
    // Use cm_id instead of client_nick_id
    $builder->select('cm_id, allotted_cap_type, allotted_cap_class, MAX(allotted_cap_distin_to) as max_distin_to');
    $builder->groupBy(['cm_id', 'allotted_cap_type', 'allotted_cap_class']);
    
    // Update the where clause to use cm_id
    if ($client_nick_id) {
        $builder->where('cm_id', $client_nick_id);
    }
    if ($capitalType) {
        $builder->where('allotted_cap_type', $capitalType);
    }
    if ($capitalClass) {
        $builder->where('allotted_cap_class', $capitalClass);
    }
    
    $query = $builder->get();
    $results = $query->getResultArray();
    
    // Return as JSON
    return $this->response->setJSON($results);
}

public function getPaidCapitalDistinctFromAndTo()
{
    $client_nick_id = $this->request->getPost('client_nick_id');
    $capitalType = $this->request->getPost('capitalType');
    $capitalClass = $this->request->getPost('capitalClass');
    
    $builder = $this->clientPaidCapitalModel->builder();
    
    // Use cm_id instead of client_nick_id
    $builder->select('cm_id, paid_cap_type, paid_cap_class, MAX(paid_cap_distin_to) as max_distin_to');
    $builder->groupBy(['cm_id', 'paid_cap_type', 'paid_cap_class']);
    
    // Update the where clause to use cm_id
    if ($client_nick_id) {
        $builder->where('cm_id', $client_nick_id);
    }
    if ($capitalType) {
        $builder->where('paid_cap_type', $capitalType);
    }
    if ($capitalClass) {
        $builder->where('paid_cap_class', $capitalClass);
    }
    
    $query = $builder->get();
    $results = $query->getResultArray();
    
    // Return as JSON
    return $this->response->setJSON($results);
}

public function getCapitalSaveRate() {
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $capType = $this->request->getPost('capType');
    $capClass = $this->request->getPost('capClass');
    $client_nick_id = $this->request->getPost('client_nick_id');
    
    // Initialize default response
    $response = [
        'cp_dt_id' => 0,
        'cp_cap_rate' => 0,
        'cp_cap_cm_id' => 0
    ];

    // Check if record already exists with these parameters
    $existingRecord = $this->clientCapitalModel
            ->where('cp_id', $capType)
            ->where('cp_cap_class', $capClass)
            ->where('cm_id', $client_nick_id)
            ->first();
    
    // If record exists, update response values
    if ($existingRecord) {
        $response['cp_dt_id'] = $existingRecord['cp_dt_id'] ?? 0;
        $response['cp_cap_rate'] = $existingRecord['cp_cap_rate'] ?? 0;
        $response['cp_cap_cm_id'] = $existingRecord['cm_id'] ?? 0;
    }

    return $this->response->setJSON($response);
}


public function getAuthCapitalSaveShare() {
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    $classType = $this->request->getPost('classType');
    
    
    // Initialize default response
    $response = [
        'auth_no_shares' => 0
    ];

    // Check if record already exists with these parameters in clt_auth_capital table
    $existingRecord = $this->clientAuthCapitalModel
            ->where('auth_cap_class', $classType)
            ->first();
    
    // If record exists, update response values
    if ($existingRecord) {
        $response['auth_no_shares'] = $existingRecord['auth_no_shares'] ?? 0;
    }

    return $this->response->setJSON($response);
}

public function capitalUpdate()
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');

    // Get and validate inputs
    $existCapClassId = $this->request->getPost('existCapClassId');
    $cp_cap_rate = $this->request->getPost('cp_cap_rate');

    if (empty($existCapClassId) || !is_numeric($existCapClassId)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid capital class ID'
        ]);
    }

    if (!is_numeric($cp_cap_rate)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid rate value'
        ]);
    }

    try {
        $updated = $this->clientCapitalModel
            ->where('cp_dt_id', $existCapClassId)
            ->where('mr_id', $usrMrId)
            ->set(['cp_cap_rate' => $cp_cap_rate])
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Capital updated successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No records were updated - record may not exist'
            ]);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error updating rate: ' . $e->getMessage()
        ]);
    }
}



}
?>