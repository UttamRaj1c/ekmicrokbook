<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Controllers\BaseController;
use App\Models\ClientMaster;
use App\Models\ShareholderMasterModel;
use App\Models\ShareholderTransactionModel;
use App\Models\ShareholderAddressModel;
use App\Models\CountryMasterModel;
use App\Models\AddressTypeModel;
use App\Models\DirectorMaster;
use ZipArchive;
use App\Models\CapitalMaster;
use App\Models\CapitalClassModel;
use App\Models\BrokerModel;
use App\Models\ShareholderNomineeModel;
use DateTime;

class ShareholderController extends BaseController
{
    protected $clientModel;
    protected $shareholderModel;
    protected $shareholderTransactionModel;
    protected $shareholderAddressModel;
    protected $countryModel;
    protected $addressTypeModel;

    public function __construct()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }
        
        $this->shareholderModel = new ShareholderMasterModel();
        $this->shareholderTransactionModel = new ShareholderTransactionModel();
        $this->addressModel = new ShareholderAddressModel();
        $this->clientModel = new ClientMaster();
        $this->countryModel = new CountryMasterModel();
        $this->addressTypeModel = new AddressTypeModel();
    }

    public function shareholdersAdd()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $addressData = $this->addressModel->findAll();
        //$shareholderData = $this->shareholderModel->getShareholderByClientId($clientId);
        //get all shareholders


        $shareholderData = $this->shareholderModel->where('mr_id',$usrMrId)->orderBy('shm_id', 'DESC')->findAll();
        $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
        // Get address types
        $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

        $brokerModel = new BrokerModel();
        $brokerData  = $brokerModel->findAll();

        

        return view('shareholderMaster/shareholderAdd', [
            'clientData'      => $clientData,
            'addressData'     => $addressData,
            'countries'       => $countries,
            'addressTypes'    => $addressTypes,
            'shareholderData' => $shareholderData,
            'brokerData'      => $brokerData
        ]);
    }


    public function shareholdersAdd2()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $addressData = $this->addressModel->findAll();
        //$shareholderData = $this->shareholderModel->getShareholderByClientId($clientId);
        //get all shareholders
        $shareholderData = $this->shareholderModel->where('mr_id',$usrMrId)->orderBy('shm_id', 'DESC')->findAll();
        $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();
        // Get address types
        $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

        $brokerModel = new BrokerModel();
        $brokerData  = $brokerModel->findAll();

        

        return view('shareholderMaster/shareholderAdd2', [
            'clientData'      => $clientData,
            'addressData'     => $addressData,
            'countries'       => $countries,
            'addressTypes'    => $addressTypes,
            'shareholderData' => $shareholderData,
            'brokerData'      => $brokerData
        ]);
    }



  public function shareholderSave() 
{
    $rules = [
        'shm_nick_name'    => 'required',
        'shm_name'         => 'required',
        'shm_dob'          => 'required',
        'shm_country_code' => 'required',
    ];

    $messages = [
        'shm_nick_name' => ['required' => 'The Nick Name is required.'],
        'shm_name'      => ['required' => 'The Name is required.'],
        'shm_dob'       => ['required' => 'The Date of Birth is required.'],
        'shm_country_code' => ['required' => 'The Country Code is required.'],
    ];

    // Age-based guardian validation
    $dobInput = $this->request->getPost('shm_dob');
    if (!empty($dobInput)) {
        $dob = new DateTime($dobInput);
        $age = (new DateTime())->diff($dob)->y;

        if ($age < 18) {
            $rules['shm_guardian'] = 'required';
            $rules['shm_relationship'] = 'required';
            $messages['shm_guardian'] = ['required' => 'Guardian name is required for minors.'];
            $messages['shm_relationship'] = ['required' => 'Relationship is required for minors.'];
        }
    }

    // Run validation
    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    // Session data
    $session = session();
    $cm_id = $session->get('selected_client_id');
    $mr_id = $session->get('usr_mr_id');

   /* if (empty($cm_id) || $cm_id <= 0) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Please select a client.',
        ]);
    }
*/
    // Check for duplicate shareholder based on shm_name, shm_nick_name, and shm_pan
    $existingShareholder = $this->shareholderModel
        ->where('shm_name', $this->request->getPost('shm_name'))
        ->where('shm_nick_name', $this->request->getPost('shm_nick_name'))
        ->where('shm_pan', $this->request->getPost('shm_pan'))
        ->first();

    if ($existingShareholder) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'A shareholder with the same Name, Nick Name, and PAN already exists.',
        ]);
    }

    // Prepare data
    $data = [
        'cm_id'                   => $cm_id ?? null,
        'shm_name'                => $this->request->getPost('shm_name'),
        'shm_nick_name'           => $this->request->getPost('shm_nick_name'),
        'shm_father_name'         => $this->request->getPost('shm_father_name'),
        'shm_mother_name'         => $this->request->getPost('shm_mother_name'),
        'shm_spouse_name'         => $this->request->getPost('shm_spouse_name'),
        'shm_pan'                 => $this->request->getPost('shm_pan'),
        'shm_dob'                 => $this->request->getPost('shm_dob'),
        'shm_guardian'            => $this->request->getPost('shm_guardian'),
        'shm_relationship'        => $this->request->getPost('shm_relationship'),
        'shm_passport_no'         => $this->request->getPost('shm_passport_no'),
        'shm_country_code'        => $this->request->getPost('shm_country_code'),
        'shm_contact_no'          => $this->request->getPost('shm_contact_no'),
        'shm_email'               => $this->request->getPost('shm_email'),
        'shm_nationality'         => $this->request->getPost('shm_nationality'),
        'shm_category'            => $this->request->getPost('shm_category'),
        'shm_resedential_status'  => $this->request->getPost('shm_resedential_status'),
        'shm_if_government'       => $this->request->getPost('shm_if_government'),
        'shm_if_individual'       => $this->request->getPost('shm_if_individual'),
        'shm_aadhar_card'         => $this->request->getPost('shm_aadhar_card'),
        'shm_plc_birth'           => $this->request->getPost('shm_plc_birth'),
        'shm_occu'                => $this->request->getPost('shm_occu'),
        'shm_boarding'            => $this->request->getPost('shm_boarding'),
        'shm_boarding_name'       => $this->request->getPost('shm_boarding_name'),
        'shm_dl'                  => $this->request->getPost('shm_dl'),
        'shm_voter'               => $this->request->getPost('shm_voter'),
        'shm_gender'              => $this->request->getPost('shm_gender'),
        'shm_photo_path'          => null,
        'shm_signature_path'      => null,
        'shm_pan_doc'             => null,
        'shm_passport_doc'        => null,
        'shm_aadhar_doc'          => null,
        'mr_id'                   => $mr_id,
        'created_at'              => date('Y-m-d H:i:s')
    ];




    // Save shareholder
    if ($this->shareholderModel->insert($data)) {
        $shareholderId = $this->shareholderModel->getInsertID();

        // Upload files from session
        $this->insertUploadDocFile($shareholderId);

        // Save demat and other details
        try {
            $this->saveDematDetailsToDatabase($shareholderId);
        } catch (\Exception $e) {
            log_message('error', 'Demat insert error: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'status'      => 'success',
            'message'     => 'Shareholder added successfully.',
            'inserted_id' => $shareholderId
        ]);
    }

    log_message('error', 'Shareholder insert failed: ' . implode(', ', (array) $this->shareholderModel->errors()));

    return $this->response->setJSON([
        'status'  => 'error',
        'message' => 'Something went wrong while saving.',
    ]);
}


private function saveDematDetailsToDatabase($shareholderId)
{
    $dematData = session()->get('demat_details') ?? [];

    if (empty($dematData)) {
        return;
    }

    $dematDetailsModel = new \App\Models\ShareholderDematModel();
    $batchData = [];

    foreach ($dematData as $item) {
        if (!empty($item['broker']) && !empty($item['ac'])) {
            $batchData[] = [
                'shm_id'       => $shareholderId,
                'broker_id'    => $item['broker'],
                'ssd_dmat_ac'  => trim($item['ac']), // Trim extra spaces
                'created_at'   => date('Y-m-d H:i:s')
            ];
        }
    }

    if (!empty($batchData)) {
        $dematDetailsModel->insertBatch($batchData);
    }

    session()->remove('demat_details');
}


    public function shareholderSavexxxx()
    {
        $rules = [
            'shm_nick_name' => 'required',
            'shm_name'      => 'required',
            'shm_no_shares' => 'required|numeric'
        ];

        $messages = [
            'shm_nick_name' => [
                'required' => 'The Nick Name is required.',
            ],
            'shm_name' => [
                'required' => 'The Name is required.',
            ],
            'shm_no_shares' => [
                'required' => 'Number of shares is required.',
                'numeric'  => 'Number of shares must be a valid number.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        // Check if shm_nick_name already exists
        $existingShareholder = $this->shareholderModel->where('shm_nick_name', $this->request->getPost('shm_nick_name'))->first();

        if ($existingShareholder) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The Nick Name is already taken. Please choose another one.'
            ]);
        }

        // Handle File Uploads
        $photoPath = null;
        $signaturePath = null;

        $session = session();

        $data = [
            'shm_name'                => $this->request->getPost('shm_name'),
            'shm_nick_name'           => $this->request->getPost('shm_nick_name'),
            'shm_father_name'         => $this->request->getPost('shm_father_name'),
            'shm_spouse_name'         => $this->request->getPost('shm_spouse_name'),
            'shm_pan'                 => $this->request->getPost('shm_pan'),
            'shm_dob'                 => $this->request->getPost('shm_dob'),
            'shm_passport_no'         => $this->request->getPost('shm_passport_no'),
            'shm_contact_no'          => $this->request->getPost('shm_contact_no'),
            'shm_email'               => $this->request->getPost('shm_email'),
            'shm_nationality'         => $this->request->getPost('shm_nationality'),
            'shm_resedential_status'  => $this->request->getPost('shm_resedential_status'),
            'shm_aadhar_card'         => $this->request->getPost('shm_aadhar_card'),
            'shm_photo_path'          => $photoPath,
            'shm_signature_path'      => $signaturePath,
            'shm_minor_major'         => $this->request->getPost('shm_minor_major') ?? 0,
            'shm_date_of_major'       => $this->request->getPost('shm_date_of_major'),
            'shm_dif_benefical_owner' => $this->request->getPost('shm_dif_benefical_owner') ?? 0,
            'shm_dif_benefical_details' => $this->request->getPost('shm_dif_benefical_details'),
            'shm_dif_mandate_owner'   => $this->request->getPost('shm_dif_mandate_owner') ?? 0,
            'shm_dif_mandate_details' => $this->request->getPost('shm_dif_mandate_details'),
            'shm_no_shares'           => $this->request->getPost('shm_no_shares'),
            'mr_id'                   => $session->get('usr_mr_id'),
            'created_at'              => date('Y-m-d H:i:s')
        ];

        // Insert Data into Database
        if ($this->shareholderModel->insert($data)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Shareholder added successfully!',
                'inserted_id'  => $this->shareholderModel->getInsertID() // Return the new shareholder ID
            ]);
        } else {
            // Log the database insert error
            log_message('error', 'Shareholder Insert Failed: ' . implode(', ', $this->shareholderModel->errors()));

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Something went wrong while saving shareholder. Try again.',
            ]);
        }
    }

public function shareholdersList()
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    // Check for valid session data
    if (!$usrMrId || !$clientId) {
        return redirect()->to('/dashboard')->with('error', 'Session expired or client not selected.');
    }

    $clientData = $this->clientModel->getClientsByMrId($usrMrId);

    $shareholderModel = new ShareholderMasterModel();

    $shareholderData = $shareholderModel->where('mr_id',$usrMrId)->findAll();

    $capitalModel = new CapitalMaster();
    $capitalData = $capitalModel->findAll();

    $capitalClassModel = new capitalClassModel();

    $capitalClassData = $capitalClassModel->findAll();

    
    $db = \Config\Database::connect(); 

    $builder = $db->table('ekm_shareh_qk_txn as am');
   $builder->select('
    am.*, 
    am.ekm_sh_txn_id as txn_id_main,
    gm.*, 
    pm.*, 
    cm.*, 
    sh.*
');

    $builder->join('ekm_shareholder_master as gm', 'gm.shm_id = am.shm_id', 'left');
    $builder->join('capital_master as pm', 'pm.cp_id = am.capital_type', 'left');
    $builder->join('capital_class_master as cm', 'cm.cp_cl_id = am.capital_class', 'left');
    $builder->join('ekm_shareh_qk_txn_certificate_wise_details as sh', 'sh.ekm_sh_txn_id = am.ekm_sh_txn_id', 'left');
    $builder->where('am.mr_id', $usrMrId);
    $builder->where('am.cm_id', $clientId);

    $allFetchData = $builder->get()->getResultArray();

    //echo "<pre>"; print_r($allFetchData); echo "</pre>"; exit();

   $data = $db->table('ekm_shareh_qk_txn_certificate_wise_details as am');
   $data->select('am.*, sh.*, gm.*');
   $data->join('ekm_shareh_qk_txn as sh', 'sh.ekm_sh_txn_id = am.ekm_sh_txn_id', 'left');
   $data->join('ekm_shareholder_master as gm', 'gm.shm_id = sh.shm_id', 'left'); 
   $data->where('am.cm_id', $clientId);

   $certificatesData = $data->get()->getResultArray();

  

  
    $db = \Config\Database::connect();

$builderData = $db->table('clt_paid_capital');

$builderData->select('
    clt_paid_capital.*, 
    cint_capital_details.*, 
    capital_class_master.*, 
    capital_master.*
');

$builderData->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_paid_capital.paid_cap_class');
$builderData->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id');
$builderData->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id');

$builderData->where('clt_paid_capital.cm_id', $clientId);

$query = $builderData->get();
$capitaldataMaster = $query->getResultArray();

    //echo "<pre>"; print_r($capitaldataMaster); echo "</pre>"; exit();


    $builderShare = $db->table('clt_paid_capital');
    $builderShare->selectSum('paid_no_shares');
    $builderShare->where('cm_id', $clientId);
    $queryShare = $builderShare->get();
    $resultShare = $queryShare->getRow();
    $totalShares = $resultShare->paid_no_shares ?? 0;



    $builder = $db->table('ekm_shareh_qk_txn_certificate_wise_details');
    $builder->selectSum('no_of_shares');
    $builder->where('cm_id', $clientId);
    $query = $builder->get();
    $result = $query->getRow();
    $totalTxnShares = $result->no_of_shares ?? 0;

    //echo "<pre>"; print_r($totalShares); echo "</pre>"; exit();

    return view('shareholderMaster/shareholderList', [
        'clientData'        => $clientData,
        'shareholderData'   => $shareholderData,
        'capitalData'       => $capitalData,
        'capitalClassData'  => $capitalClassData,
        'allFetchData'      => $allFetchData,
        'certificatesData'  => $certificatesData,
        'capitaldataMaster' => $capitaldataMaster,
        'totalShares'      => $totalShares,
        'totalTxnShares'   => $totalTxnShares
    ]);
}


 public function getCertificateValue() {
    $clientId = $this->request->getPost('cm_id');

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID is required.'
        ]);
    }

    $db = \Config\Database::connect(); 
    $builder = $db->table('ekm_shareh_qk_txn_certificate_wise_details as am');
    $builder->select('am.*, sh.*, gm.*');
    $builder->join('ekm_shareh_qk_txn as sh', 'sh.ekm_sh_txn_id = am.ekm_sh_txn_id', 'left');
    $builder->join('ekm_shareholder_master as gm', 'gm.shm_id = sh.shm_id', 'left'); 
    $builder->where('am.cm_id', $clientId);

    $certificatesData = $builder->get()->getResultArray();

    return $this->response->setJSON([
        'success' => true,
        'data' => $certificatesData
    ]);
}


public function saveShareholderTransactionData()  
{
    $session = session();
    $db = \Config\Database::connect();

    try {
        $mr_id        = $session->get('usr_mr_id');
        $client_id    = $this->request->getPost('clientNickOption');
        $shm_id       = $this->request->getPost('shm_id');
        $shm_name     = $this->request->getPost('shm_name');
        $shm_nick     = $this->request->getPost('shm_nick_name');
        $shm_father   = $this->request->getPost('shm_father_name');

       
        $shmExists = $db->table('ekm_shareholder_master')->where('shm_id', $shm_id)->countAllResults();
        if ($shmExists == 0) {
            return $this->response->setJSON([
                'status' => 'not_found',
                'message' => 'The selected shareholder does not exist.'
            ]);
        }

        $db->transStart(); 


        $updateData = [];
        if (!empty($shm_nick)) {
            $updateData['shm_nick_name'] = $shm_nick;
        }
        if (!empty($shm_father)) {
            $updateData['shm_father_name'] = $shm_father;
        }
        if (!empty($updateData)) {
            $updated = $db->table('ekm_shareholder_master')->where('shm_id', $shm_id)->update($updateData);
            if (!$updated) {
                throw new \RuntimeException('Failed to update shareholder master: ' . $db->error()['message']);
            }
        }

        
        $prefix = trim($this->request->getPost('ekm_sh_folio_prefix'));
        $prefix = $prefix !== '' ? $prefix : '-';

        $txnData = [
            'shm_id'              => $shm_id,
            'mr_id'               => $mr_id,
            'cm_id'               => $client_id,
            'ekm_sh_folio_prefix' => $prefix,
            'ekm_sh_folio_no'     => $this->request->getPost('ekm_sh_folio_no'),
            'capital_type'        => $this->request->getPost('capital_type'),
            'capital_class'       => $this->request->getPost('capital_class'),
            'shm_joint_holder'    => $this->request->getPost('shm_joint_holder'),
            'divident_mandate'    => $this->request->getPost('divident_mandate'),
            'shareholding_no'     => $this->request->getPost('shareholding_no'),
            'shm_promoter'        => $this->request->getPost('shm_promoter'),
            'created_at'          => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s')
        ];

        $txnExists = $db->table('ekm_shareh_qk_txn')
    ->where('shm_id', $shm_id)
    ->where('cm_id', $client_id)
    ->where('mr_id', $mr_id)
    ->countAllResults();

if ($txnExists > 0) {
    return $this->response->setJSON([
        'status' => 'error',
        'message' => 'Shareholder already exists in this section.'
    ]);
}


        if (!$db->table('ekm_shareh_qk_txn')->insert($txnData)) {
            throw new \RuntimeException('Failed to insert shareholder transaction: ' . $db->error()['message']);
        }

        $insertedTxnId = $db->insertID();

        
        $nomineesJson = $this->request->getPost('nominees');
        if (!empty($nomineesJson)) {
            $nominees = json_decode($nomineesJson, true);
            if (is_array($nominees)) {
                $nomineeTable = $db->table('ekm_shareholder_nominee_details');
                foreach ($nominees as $nominee) {
                    if (!isset($nominee['name'], $nominee['relation'], $nominee['percentage'])) continue;

                    $nomineeTable->insert([
                        'ekm_sh_txn_id'    => $insertedTxnId,
                        'shn_nominee_name' => $nominee['name'],
                        'shn_relation'     => $nominee['relation'],
                        'shn_percentage'   => $nominee['percentage'],
                        'mr_id'            => $mr_id,
                        'cm_id'            => $client_id,
                        'created_at'       => date('Y-m-d'),
                        'updated_at'       => date('Y-m-d'),
                    ]);
                }
            }
        }

        
        $certificatesJson = $this->request->getPost('certificates');
        if (!empty($certificatesJson)) {
            $certificates = json_decode($certificatesJson, true);
            if (is_array($certificates)) {
                $certTable = $db->table('ekm_shareh_qk_txn_certificate_wise_details');
                foreach ($certificates as $cert) {
                    if (!isset($cert['no_of_shares'], $cert['share_from'], $cert['share_to'], $cert['certificate_no'])) continue;

                    $certTable->insert([
                        'ekm_sh_txn_id'   => $insertedTxnId,
                        'no_of_shares'    => $cert['no_of_shares'],
                        'shares_from'     => $cert['share_from'],
                        'shares_to'       => $cert['share_to'],
                        'certificate_no'  => $cert['certificate_no'],
                        'mr_id'           => $mr_id,
                        'cm_id'           => $client_id,
                        'created_at'      => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaction failed during DB insert.');
        }

        return $this->response->setJSON([
            'status'         => 'success',
            'message'        => 'Shareholding details of ' . esc($shm_name) . ' saved successfully!',
            'transaction_id' => $insertedTxnId
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error saving shareholder transaction: ' . $e->getMessage());
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'A database error occurred: ' . $e->getMessage()
        ]);
    }
}




public function updateShareholderTransactionData()
{
    $session = session();
    $db = \Config\Database::connect();

    try {
        $mr_id     = $session->get('usr_mr_id');
        $client_id = $this->request->getPost('clientNickOption');
        $shm_id    = $this->request->getPost('shm_id');
        $shm_name  = $this->request->getPost('shm_name');
        $txnId     = $this->request->getPost('ekm_sh_txn_id');

        $shm_nick_name   = $this->request->getPost('shm_nick_name');
        $shm_father_name = $this->request->getPost('shm_father_name');

        if (empty($txnId) || !is_numeric($txnId)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid transaction ID.'
            ]);
        }

        // Validate shareholder existence
        $shmExists = $db->table('ekm_shareholder_master')
                        ->where('shm_id', $shm_id)
                        ->countAllResults();

        if ($shmExists == 0) {
            return $this->response->setJSON([
                'status'  => 'not_found',
                'message' => 'The selected shareholder does not exist.'
            ]);
        }

        $db->transStart(); // Start transaction

        // Update shareholder master nick name and father name if provided
        $updateShm = [];
        if (!empty($shm_nick_name))   $updateShm['shm_nick_name']   = $shm_nick_name;
        if (!empty($shm_father_name)) $updateShm['shm_father_name'] = $shm_father_name;

        if (!empty($updateShm)) {
            $db->table('ekm_shareholder_master')
                ->where('shm_id', $shm_id)
                ->update($updateShm);
        }

        // Prepare transaction update data
        $txnData = [
            'shm_id'              => $shm_id,
            'mr_id'               => $mr_id,
            'cm_id'               => $client_id,
            'ekm_sh_folio_prefix' => $this->request->getPost('ekm_sh_folio_prefix'),
            'ekm_sh_folio_no'     => $this->request->getPost('ekm_sh_folio_no'),
            'capital_type'        => $this->request->getPost('capital_type'),
            'capital_class'       => $this->request->getPost('capital_class'),
            'shareholding_no'     => $this->request->getPost('shareholding_no'),
            'shm_promoter'     => $this->request->getPost('shm_promoter'),
            'shm_joint_holder'    => $this->request->getPost('shm_joint_holder'),
            'divident_mandate'    => $this->request->getPost('divident_mandate'),
            'updated_at'          => date('Y-m-d H:i:s')
        ];

        $updateSuccess = $db->table('ekm_shareh_qk_txn')
                            ->where('ekm_sh_txn_id', $txnId)
                            ->update($txnData);

        if (!$updateSuccess) {
            throw new \RuntimeException('Failed to update shareholder transaction.');
        }

        // Delete old nominee records
        /*$db->table('ekm_shareholder_nominee_details')
           ->where('ekm_sh_txn_id', $txnId)
           ->delete();*/

        // Insert new nominee records
        $nomineesJson = $this->request->getPost('nominees');

         

        if (!empty($nomineesJson)) {
            $nominees = json_decode($nomineesJson, true);
            if (is_array($nominees)) {
                $nomineeTable = $db->table('ekm_shareholder_nominee_details');
                foreach ($nominees as $nominee) {
                    if (!isset($nominee['name'], $nominee['relation'], $nominee['percentage'])) {
                        continue;
                    }

                    $nomineeTable->insert([
                        'ekm_sh_txn_id'    => $txnId,
                        'shn_nominee_name' => $nominee['name'], 
                        'shn_relation'     => $nominee['relation'],
                        'shn_percentage'   => $nominee['percentage'],
                        'mr_id'            => $mr_id,
                        'cm_id'            => $client_id,
                        'created_at'          => date('Y-m-d'),
                        'updated_at'          => date('Y-m-d')
                    ]);



                }
            }
        }

        // Delete old certificate records
        /*$db->table('ekm_shareh_qk_txn_certificate_wise_details')
           ->where('ekm_sh_txn_id', $txnId)
           ->delete();*/

        // Insert new certificate records
        $certificatesJson = $this->request->getPost('certificates');
        if (!empty($certificatesJson)) {
            $certificates = json_decode($certificatesJson, true);
            if (is_array($certificates)) {
                $certTable = $db->table('ekm_shareh_qk_txn_certificate_wise_details');
                foreach ($certificates as $cert) {
                    if (!isset($cert['no_of_shares'], $cert['share_from'], $cert['share_to'], $cert['certificate_no'])) {
                        continue;
                    }

                    $certTable->insert([
                        'ekm_sh_txn_id'   => $txnId,
                        'no_of_shares'    => $cert['no_of_shares'],
                        'shares_from'     => $cert['share_from'],
                        'shares_to'       => $cert['share_to'],
                        'certificate_no'  => $cert['certificate_no'],
                        'created_at'      => date('Y-m-d H:i:s'),
                        'mr_id'           => $mr_id,
                        'cm_id'           => $client_id
                    ]);
                }
            }
        }

        $db->transComplete(); // Commit transaction

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaction failed during DB update.');
        }

        return $this->response->setJSON([
            'status'         => 'success',
            'message'        => 'Shareholding details of ' . esc($shm_name) . ' updated successfully!',
            'transaction_id' => $txnId
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error updating shareholder transaction: ' . $e->getMessage());

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'A database error occurred: ' . $e->getMessage()
        ]);
    }
}











public function saveNominee()
{
    
    $input = $this->request->getJSON(true);


$data = [
    'shn_nominee_name' => $input['nominee_name'],
    'shn_relation'     => $input['relation'],
    'shn_percentage'   => $input['percentage'],
    'mr_id'            => session()->get('usr_mr_id'),
    'cm_id'            => session()->get('selected_client_id'),
    'ekm_sh_txn_id'    => 1
];


try {
    $model = new \App\Models\ShareholderNomineeModel();
    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Nominee saved successfully'
        ]);
    }

    return $this->response->setJSON([
        'success' => false,
        'message' => 'Insert failed',
        'errors' => $model->errors() ?: ['general' => 'Unknown DB error.']
    ]);

} catch (\Exception $e) {
    log_message('error', 'Save nominee error: ' . $e->getMessage());
    return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

}


public function deleteShareholderTransaction()
{
    
    try {
        $recordId = $this->request->getPost('id');


        if (!$recordId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid record ID.'
            ]);
        }

        $deleted = $this->shareholderTransactionModel
            ->where('ekm_sh_txn_id', $recordId)
            ->delete();

        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Shareholder transaction deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete shareholder transaction.'
            ]);
        }
    } catch (\Throwable $e) {
        log_message('error', 'Delete failed: ' . $e->getMessage());
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Server error: ' . $e->getMessage()
        ])->setStatusCode(500);
    }
}




    public function saveShareholderAddress()
    {
        $validation = \Config\Services::validation();

        // Validation rules
        $rules = [
            'da_address_type' => 'required|integer',
            'da_add_1' => 'required',
            'da_active_date' => 'required|valid_date',
            'da_set_add_type' => 'required|in_list[home,office,other]',
        ];

        $messages = [
            'da_address_type' => [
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
            'sm_id' => $this->request->getPost('dm_id'),
            'sa_add_type' => $this->request->getPost('da_address_type'),
            'sa_add_1' => $this->request->getPost('da_add_1'),
            'sa_add_2' => $this->request->getPost('da_add_2'),
            'sa_add_3' => $this->request->getPost('da_add_3'),
            'sa_state' => $this->request->getPost('da_state'),
            'sa_pin_code' => $this->request->getPost('da_pin_code'),
            'sa_active_date' => $this->request->getPost('da_active_date'),
            'sa_set_add_type' => $this->request->getPost('da_set_add_type'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('ekm_shareholder_address');
        $builder->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Address saved successfully!'
        ]);
    }

    public function checkShareholderNickName()
{
    $nickName = $this->request->getPost('dm_nick_name');
    
    // Check if nickname exists in the database
    $existingDirector = $this->shareholderModel->where('shm_nick_name', $nickName)->first();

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

public function deleteshareholdersOld()
{
    $id = $this->request->getPost('id');
    
    try {
        $deleted = $this->shareholderModel->delete($id);
        
        if ($deleted) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Shareholder record deleted successfully'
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


public function deleteShareholder($id)
{
    $db = \Config\Database::connect();

    try {
        // Check if record exists
        $builder = $db->table('ekm_shareholder_master');
        $record = $builder->where('shm_id', $id)->get()->getRow();

        if (!$record) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        // Delete the record
        $builder->where('shm_id', $id)->delete();

        return redirect()->back()->with('success', 'Shareholder deleted successfully.');
    } catch (\Exception $e) {
        log_message('error', 'Error deleting shareholder: ' . $e->getMessage());

        return redirect()->back()->with('error', 'An error occurred while deleting the transaction.');
    }
}

public function saveDematToSession()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(405)->setJSON(['success' => false]);
    }

    $input = $this->request->getJSON(true);

    if (empty($input['broker']) || empty($input['ac'])) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Missing broker or demat account number.'
        ]);
    }

    $dematData = session()->get('demat_details') ?? [];

    // Check for duplicates
    foreach ($dematData as $item) {
        if (
            $item['broker'] === $input['broker'] &&
            strtolower($item['ac']) === strtolower($input['ac']) 
        ) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This entry already exists.'
            ]);
        }
    }

    // Add new entry
    $dematData[] = [
        'broker' => $input['broker'],
        'ac'     => $input['ac']
    ];

    session()->set('demat_details', $dematData);

    return $this->response->setJSON([
        'success' => true,
        'data'    => $dematData
    ]);
}


public function removeDematFromSession()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(405)->setJSON(['success' => false]);
    }

    $input = $this->request->getJSON(true);
    $dematData = session()->get('demat_details') ?? [];

    // Remove matching entry
    $filteredData = array_filter($dematData, function ($item) use ($input) {
        return !(
            $item['broker'] === $input['broker'] &&
            strtolower($item['ac']) === strtolower($input['ac'])
        );
    });

    session()->set('demat_details', array_values($filteredData));

    return $this->response->setJSON([
        'success' => true,
        'data'    => array_values($filteredData)
    ]);
}

public function getDematFromSession()
{
    $dematData = session()->get('demat_details') ?? [];

    return $this->response->setJSON([
        'success' => true,
        'data'    => $dematData,
        'count'   => count($dematData)
    ]);
}


public function saveJointHolder()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(405)->setJSON(['success' => false]);
    }

    $input = $this->request->getJSON(true);
    
    // Validate required fields
    if (empty($input['joint_name']) || empty($input['father_name'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'All fields are required',
            'errors' => [
                'joint_name' => empty($input['joint_name']) ? 'Joint holder name is required' : '',
                'father_name' => empty($input['father_name']) ? 'Father/Spouse name is required' : ''
            ]
        ]);
    }

    $jointHolderModel = new \App\Models\ShareholderJointHolderModel();
    $userId = session()->get('usr_mr_id');
    
    // Check for duplicates
    $existing = $jointHolderModel
        ->where('sjh_name', $input['joint_name'])
        ->where('created_by', $userId)
        ->first();

    if ($existing) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'This joint holder name already exists for your account',
            'errors' => [
                'joint_name' => 'Joint holder name already exists'
            ]
        ]);
    }

    $data = [
        'sjh_name' => $input['joint_name'],
        'sjh_father_name' => $input['father_name'],
        'sjh_spouse_name' => $input['spouse_name'] ?? null,
        'sjh_nominee_name' => $input['nominee_name'],
        'sjh_relationship' => $input['relationship'],
        'sjh_percentage' => $input['percentage'],
        'created_by' => $userId,
        'created_at' => date('Y-m-d H:i:s')
    ];

    try {
        if ($jointHolderModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Joint holder saved successfully',
                'data' => $data
            ]);
        }
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Validation error',
            'errors' => $jointHolderModel->errors()
        ]);
        
    } catch (\Exception $e) {
        log_message('error', 'Failed to save joint holder: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ]);
    }
}















public function shareholderSearch(){

    session()->remove('selected_client_id');

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    
    $companyModel = new ClientMaster();

    $companyData = $companyModel->where('mr_id',$usrMrId)->findAll();

    return view('shareholderMaster/shareholderSearch',
        [
            'companyData' => $companyData
        ]);
}


public function shareholderSearchDetails()
{
    $input = $this->request->getJSON(true);  

    $pan  = $input['pan'] ?? null;
    $name = $input['name'] ?? null;
    $dob  = $input['dob'] ?? null;
    $nameFilterType     = $input['name_filter_type'] ?? 'anywhere'; 
    $nameFilterTypePan  = $input['name_filter_type_pan'] ?? 'anywhere';

    $model = new ShareholderMasterModel();
    $builder = $model;

    // Apply PAN filter with case-insensitive uppercase match
     // PAN - Flexible filtering
    if (!empty($pan)) {
        switch ($nameFilterTypePan) {
            case 'exact':
                $builder = $builder->where('shm_pan', $pan);
                break;
            case 'start':
                $builder = $builder->like('shm_pan', $pan, 'after'); // pan%
                break;
            case 'end':
                $builder = $builder->like('shm_pan', $pan, 'before'); // %pan
                break;
            case 'anywhere':
            default:
                $builder = $builder->like('shm_pan', $pan); // %pan%
                break;
        }
    }


    // Apply Name filter
    if (!empty($name)) {
        switch ($nameFilterType) {
            case 'exact':
                $builder = $builder->where('shm_name', $name);
                break;
            case 'start':
                $builder = $builder->like('shm_name', $name, 'after');
                break;
            case 'end':
                $builder = $builder->like('shm_name', $name, 'before');
                break;
            case 'anywhere':
            default:
                $builder = $builder->like('shm_name', $name);
                break;
        }
    }

    // Apply DOB filter
    if (!empty($dob)) {
        $builder = $builder->where('shm_dob', $dob);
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



public function shareholderSearchDetailsDirector() 
{
    $input = $this->request->getJSON(true);  

    $pan  = trim($input['pan'] ?? '');
    $name = trim($input['name'] ?? '');
    $dob  = trim($input['dob'] ?? '');
    $nameFilterType     = $input['name_filter_type'] ?? 'anywhere'; 
    $nameFilterTypePan  = $input['name_filter_type_pan'] ?? 'anywhere';

    try {
        $directorModel = new \App\Models\DirectorMaster();

        // ✅ Step 1: Check if only PAN exists
        if ($pan !== '') {
            $panExists = $directorModel->where('dm_pan', $pan)->first();
            if ($panExists) {
                return $this->response->setJSON([
                    'success' => false,
                    'status'  => 'director_exists_pan',
                    'message' => 'A director with the same PAN already exists. Import not allowed.',
                    'director_data' => $panExists
                ]);
            }
        }

        // ✅ Step 2: Check if PAN + NAME match
        if ($pan !== '' && $name !== '') {
            $panNameMatch = $directorModel
                ->where('dm_pan', $pan)
                ->where('dm_name', $name)
                ->first();

            if ($panNameMatch) {
                return $this->response->setJSON([
                    'success' => false,
                    'status' => 'director_exists_pan_name',
                    'message' => 'A director with the same PAN and Name already exists. Import not allowed.',
                    'director_data' => $panNameMatch
                ]);
            }
        }

        // ✅ Step 3: Check if only DOB exists
        if ($dob !== '') {
            $dobExists = $directorModel->where('dm_dob', $dob)->first();
            if ($dobExists) {
                return $this->response->setJSON([
                    'success' => false,
                    'status' => 'director_exists_dob',
                    'message' => 'A director with the same DOB already exists. Import not allowed.',
                    'director_data' => $dobExists
                ]);
            }
        }

        // ✅ Step 4: Check if DOB + NAME match
        if ($dob !== '' && $name !== '') {
            $dobNameMatch = $directorModel
                ->where('dm_dob', $dob)
                ->where('dm_name', $name)
                ->first();

            if ($dobNameMatch) {
                return $this->response->setJSON([
                    'success' => false,
                    'status' => 'director_exists_dob_name',
                    'message' => 'A director with the same DOB and Name already exists. Import not allowed.',
                    'director_data' => $dobNameMatch
                ]);
            }
        }

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'status' => 'error',
            'message' => 'Server error while checking director: ' . $e->getMessage()
        ]);
    }

    // ✅ Step 5: Search Shareholder if no director matches
    try {
        $model = new \App\Models\ShareholderMasterModel();
        $builder = $model;

        if ($pan !== '') {
            switch ($nameFilterTypePan) {
                case 'exact':
                    $builder = $builder->where('shm_pan', $pan);
                    break;
                case 'start':
                    $builder = $builder->like('shm_pan', $pan, 'after');
                    break;
                case 'end':
                    $builder = $builder->like('shm_pan', $pan, 'before');
                    break;
                case 'anywhere':
                default:
                    $builder = $builder->like('shm_pan', $pan);
                    break;
            }
        }

        if ($name !== '') {
            switch ($nameFilterType) {
                case 'exact':
                    $builder = $builder->where('shm_name', $name);
                    break;
                case 'start':
                    $builder = $builder->like('shm_name', $name, 'after');
                    break;
                case 'end':
                    $builder = $builder->like('shm_name', $name, 'before');
                    break;
                case 'anywhere':
                default:
                    $builder = $builder->like('shm_name', $name);
                    break;
            }
        }

        if ($dob !== '') {
            $builder = $builder->where('shm_dob', $dob);
        }

        $data = $builder->findAll();

        return $this->response->setJSON([
            'success' => true,
            'status'  => 'shareholder_found',
            'message' => 'Matching shareholder(s) found.',
            'data'    => $data
        ]);

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'status' => 'error',
            'message' => 'Server error while searching shareholder: ' . $e->getMessage()
        ]);
    }
}





public function shareholderEditDetails($id){

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();
    
    $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();
   

   $model = new ShareholderMasterModel();
   
   $shareholderData = $model->find($id);

   

   $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

   $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_shareholder_address');

    $shareholderAddress = $builder->where('sm_id', $id)->get()->getResultArray();

     $brokerModel = new BrokerModel();
     $brokerData  = $brokerModel->findAll();


    return view('shareholderMaster/shareholderEdit',
        [
            'shareholderData' => $shareholderData,
            'addressTypes'    => $addressTypes,
            'countries'       => $countries,
            'shareholderAddress' =>$shareholderAddress,
            'brokerData'      => $brokerData,
            'clientData'      => $clientData,

        ]);
}


public function shareholderEditDetails2($id){

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();
    
    $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();
   

   $model = new ShareholderMasterModel();
   
   $shareholderData = $model->find($id);

   $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

   $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_shareholder_address');

    $shareholderAddress = $builder->where('sm_id', $id)->get()->getResultArray();

     $brokerModel = new BrokerModel();
     $brokerData  = $brokerModel->findAll();


    return view('shareholderMaster/shareholderEdit2',
        [
            'shareholderData' => $shareholderData,
            'addressTypes'    => $addressTypes,
            'countries'       => $countries,
            'shareholderAddress' =>$shareholderAddress,
            'brokerData'      => $brokerData,
            'clientData'      => $clientData,

        ]);
}




  public function shareholderUpdate()
{
    $rules = [
        'shm_nick_name'      => 'required',
        'shm_name'           => 'required',
        'shm_dob'            => 'required',
        'shm_country_code'   => 'required'
    ];

    $messages = [
        'shm_nick_name' => [
            'required' => 'The Nick Name is required.',
        ],
        'shm_name' => [
            'required' => 'The Name is required.',
        ],
        'shm_country_code' => [
            'required' => 'The Country Code is required.',
        ],
        'shm_dob' => [
            'required' => 'The Date of Birth is required.',
        ]
    ];

    // Add conditional validation for guardian if under 18
    if (!empty($this->request->getPost('shm_dob'))) {
        $dob = new DateTime($this->request->getPost('shm_dob'));
        $today = new DateTime();
        $age = $today->diff($dob)->y;

        if ($age < 18) {
            $rules['shm_guardian'] = 'required';
            $messages['shm_guardian'] = [
                'required' => 'Guardian name is required for minors (under 18 years old).'
            ];

            $rules['shm_relationship'] = 'required';
            $messages['shm_relationship'] = [
                'required' => 'Relationship is required for minors (under 18 years old).'
            ];
        }
    }

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    // Session and Client Check
    $session = session();
    $cm_id = $session->get('selected_client_id');
    if (!$cm_id || $cm_id <= 0) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Please select client nick name.',
        ]);
    }

    $shm_id = $this->request->getPost('inserted_id');
    if (!$shm_id || !is_numeric($shm_id)) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Invalid or missing Shareholder ID.',
        ]);
    }

    // Prepare data
    $data = [
        'cm_id'                   => $cm_id,
        'shm_name'                => $this->request->getPost('shm_name'),
        'shm_nick_name'           => $this->request->getPost('shm_nick_name'),
        'shm_father_name'         => $this->request->getPost('shm_father_name'),
        'shm_mother_name'         => $this->request->getPost('shm_mother_name'),
        'shm_spouse_name'         => $this->request->getPost('shm_spouse_name'),
        'shm_pan'                 => $this->request->getPost('shm_pan'),
        'shm_dob'                 => $this->request->getPost('shm_dob'),
        'shm_guardian'            => $this->request->getPost('shm_guardian'),
        'shm_relationship'        => $this->request->getPost('shm_relationship'),
        'shm_passport_no'         => $this->request->getPost('shm_passport_no'),
        'shm_country_code'        => $this->request->getPost('shm_country_code'),
        'shm_contact_no'          => $this->request->getPost('shm_contact_no'),
        'shm_email'               => $this->request->getPost('shm_email'),
        'shm_nationality'         => $this->request->getPost('shm_nationality'),
        'shm_category'            => $this->request->getPost('shm_category'),
        'shm_resedential_status'  => $this->request->getPost('shm_resedential_status'),
        'shm_if_government'       => $this->request->getPost('shm_if_government'),
        'shm_promoter'            => $this->request->getPost('shm_promoter'),
        'shm_aadhar_card'         => $this->request->getPost('shm_aadhar_card'),
        'shm_if_individual'       => $this->request->getPost('shm_if_individual'),
        'shm_plc_birth'           => $this->request->getPost('shm_plc_birth'),
        'shm_occu'                => $this->request->getPost('shm_occu'),
        'shm_boarding'            => $this->request->getPost('shm_boarding'),
        'shm_boarding_name'       => $this->request->getPost('shm_boarding_name'),
        'shm_dl'                  => $this->request->getPost('shm_dl'),
        'shm_voter'               => $this->request->getPost('shm_voter'),
        'shm_gender'              => $this->request->getPost('shm_gender'),
        'shm_photo_path'          => null,
        'shm_signature_path'      => null,
        'shm_pan_doc'             => null,
        'shm_passport_doc'        => null,
        'shm_aadhar_doc'          => null,
        'mr_id'                   => $session->get('usr_mr_id'),
        'updated_at'              => date('Y-m-d H:i:s')
    ];


    // Update Shareholder
    if ($this->shareholderModel->update($shm_id, $data)) {
        return $this->response->setJSON([
            'status'      => 'success',
            'message'     => 'Shareholder updated successfully!',
            'inserted_id' => $shm_id
        ]);
    } else {
        // Log error
        log_message('error', 'Shareholder update failed: ' . implode(', ', $this->shareholderModel->errors()));

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Something went wrong. Try again.'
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

    $uploadPath = 'images/clients/temp/';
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


private function insertUploadDocFile($shareholderId)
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

    $uploadPath = FCPATH . 'images/shareholder/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $db = \Config\Database::connect();
    switch ($uploadDocType) {
        case 'pan_doc':
            $builder = $db->table('files_shareholder_pan');
            break;
        case 'aadhar_doc':
            $builder = $db->table('files_shareholder_aadhar');
            break;
        case 'photo_doc':
            $builder = $db->table('files_shareholder_photo');
            break;
        case 'passport_doc':
            $builder = $db->table('files_shareholder_passport');
            break;
        case 'signature_doc':
            $builder = $db->table('files_shareholder_signature');
            break;
        case 'dl_doc':
            $builder = $db->table('files_shareholder_dl');
            break;
        case 'voter_doc':
            $builder = $db->table('files_shareholder_voter');
            break;
        default:
            return;
    }

    foreach ($uploadedFiles as $file) {
        if ($file instanceof \CodeIgniter\HTTP\Files\UploadedFile && $file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getClientName();
            $extension = $file->getClientExtension();
            $timestamp = time();
            $randomStr = bin2hex(random_bytes(4));
            $finalName = pathinfo($originalName, PATHINFO_FILENAME) . "_{$timestamp}_{$randomStr}." . $extension;

            $file->move($uploadPath, $finalName);
            $relativePath = 'images/shareholder/' . $finalName;

            $builder->insert([
                'refference_id' => $shareholderId,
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







public function uploadDocFileUpdate()
{
    $request = service('request');
    $session = session();

    $uploadDocType = $request->getPost('uploadDocType');
    $shm = $request->getPost('shm'); // This will be saved as refference_id
    $mr_id = $session->get('usr_mr_id');
    $files = $request->getFiles();

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = FCPATH . 'images/shareholder/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $uploadedFiles = $files['uploadDocFile'];
    if (!is_array($uploadedFiles)) {
        $uploadedFiles = [$uploadedFiles];
    }

    try {
        $db = \Config\Database::connect();
        switch ($uploadDocType) {
            case 'pan_doc':
                $builder = $db->table('files_shareholder_pan');
                break;
            case 'aadhar_doc':
                $builder = $db->table('files_shareholder_aadhar');
                break;
            case 'photo_doc':
                $builder = $db->table('files_shareholder_photo');
                break;
            case 'passport_doc':
                $builder = $db->table('files_shareholder_passport');
                break;
            case 'signature_doc':
                $builder = $db->table('files_shareholder_signature');
                break;
            case 'dl_doc':
                $builder = $db->table('files_shareholder_dl');
                break;
            case 'voter_doc':
                $builder = $db->table('files_shareholder_voter');
                break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

        foreach ($uploadedFiles as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $originalName = $file->getClientName();
                $extension = $file->getClientExtension();
                $timestamp = time();
                $randomStr = bin2hex(random_bytes(4));
                $finalName = pathinfo($originalName, PATHINFO_FILENAME) . $extension;

                $file->move($uploadPath, $finalName);
                $relativePath = 'images/director/' . $finalName;

                $docData = [
                    'refference_id' => $shm,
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

public function fetchUploadedFiles()
{
    try {
        $shm = $this->request->getPost('shm');
        $docType = $this->request->getPost('docType');

        if (empty($shm)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Shareholder ID is required.'
            ]);
        }

         
        $db = \Config\Database::connect();
        $builder = null;

        switch ($docType) {
            case 'pan_doc':
                $builder = $db->table('files_shareholder_pan');
                break;
            case 'aadhar_doc':
                $builder = $db->table('files_shareholder_aadhar');
                break;
            case 'photo_doc':
                $builder = $db->table('files_shareholder_photo');
                break;
            case 'passport_doc':
                $builder = $db->table('files_shareholder_passport');
                break;
            case 'signature_doc':
                $builder = $db->table('files_shareholder_signature');
                break;
            case 'dl_doc':
                $builder = $db->table('files_shareholder_dl');
                break;
            case 'voter_doc':
                $builder = $db->table('files_shareholder_voter');
                break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
        }

        // ✅ FIXED: Use get()->getResultArray() instead of findAll()
        $files = $builder->where('refference_id', $shm)->get()->getResultArray();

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
        $shm     = trim($request->getPost('shm'));
        $docType = strtolower(trim($request->getPost('docType')));

        // Validate inputs
        if (empty($fileIds) || empty($shm) || empty($docType)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required parameters (fileIds, shareholder id, docType).'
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
            'pan_doc'      => 'files_shareholder_pan',
            'aadhar_doc'   => 'files_shareholder_aadhar',
            'photo_doc'    => 'files_shareholder_photo',
            'passport_doc' => 'files_shareholder_passport',
            'signature_doc' => 'files_shareholder_signature',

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
                            ->where('refference_id', $shm)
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

                log_message('info', "Deleted file ID: {$fileId}, Shareholder Id: {$shm}, Path: {$filePath}");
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
    $shm = $request->getPost('shm');
    $docType = strtolower($request->getPost('docType'));

}


public function addShareholderAddress()
{
    $data = [
        'sm_id' => $this->request->getPost('dm_id'),
        'sa_add_type' => $this->request->getPost('address_type'),
        'sa_add_1' => $this->request->getPost('da_add_1'),
        'sa_add_2' => $this->request->getPost('da_add_2'),
        'sa_add_3' => $this->request->getPost('da_add_3'),
        'sa_state' => $this->request->getPost('da_state'),
        'sa_pin_code' => $this->request->getPost('da_pin_code'),
        'sa_active_date' => $this->request->getPost('da_active_date'),
        'sa_set_add_type' => $this->request->getPost('da_set_add_type'),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_shareholder_address');
    $builder->insert($data);

    // Get the last inserted ID
    $insertId = $db->insertID();

    return $this->response->setJSON([
        'status' => 'success',
        'message' => 'Address saved successfully!',
        'sa_id' => $insertId
    ]);
}


 

public function showShareholderAddress(){


     $saId = $this->request->getPost('sa_id');

    if ($saId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'addressData' => null,  
        ]);
    }

    if (!$saId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Shareholder ID not received.'
        ]);
    }

    $model = new DirectorAddressModel();

    $addressData = $model->where('sm_id',$saId)->findAll();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Address Details',
        'data' => $addressData,
    ]);
}




public function shareholderImportData($id){
   
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

   $model = new DirectorMaster();
   
   $diretorData = $model->find($id);

    

   $addressTypes = $this->addressTypeModel->orderBy('type_name', 'ASC')->findAll();

   $countries = $this->countryModel->orderBy('name', 'ASC')->findAll();

   $brokerModel = new BrokerModel();

   $brokerData  = $brokerModel->findAll();

   $shareholderData = $this->shareholderModel->where('mr_id',$usrMrId)->orderBy('shm_id', 'DESC')->findAll();

 

    return view('shareholderMaster/shareholderAdd',
        [
            'shareholderData' => $shareholderData,
            'addressTypes'    => $addressTypes,
            'countries'       => $countries,
            'brokerData'      => $brokerData,
            'diretorData'     => $diretorData
        ]);
}


 public function editShareholderTxn($id){


    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    // Check for valid session data
    if (!$usrMrId || !$clientId) {
        return redirect()->to('/dashboard')->with('error', 'Session expired or client not selected.');
    }

    $clientData = $this->clientModel->getClientsByMrId($usrMrId);
    $shareholderData = $this->shareholderModel->getShareholderByUserId($usrMrId);

    $capitalModel = new CapitalMaster();
    $capitalData = $capitalModel->findAll();

    $capitalClassModel = new capitalClassModel();
    $capitalClassData = $capitalClassModel->findAll();

    $nomineeModel = new ShareholderNomineeModel();

    $nomineeData = $nomineeModel->where('ekm_sh_txn_id',$id)->findAll();

    $db = \Config\Database::connect();

    $certData = $db->table('ekm_shareh_qk_txn_certificate_wise_details');
    $certData->select('id, ekm_sh_txn_id, no_of_shares, shares_from, shares_to, certificate_no');
    $certData->where('ekm_sh_txn_id', $id);
    $certificatesList = $certData->get()->getResultArray();

    //echo "<pre>"; print_r($certificatesList); echo "</pre>"; exit();


     
    $builder = $db->table('ekm_shareh_qk_txn as am');
    $builder->select('am.*, gm.*, pm.*, cm.*');
    $builder->join('ekm_shareholder_master as gm', 'gm.shm_id = am.shm_id', 'left');
    $builder->join('capital_master as pm', 'pm.cp_id = am.capital_type', 'left');
    $builder->join('capital_class_master as cm', 'cm.cp_cl_id = am.capital_class', 'left');
    $builder->where('am.ekm_sh_txn_id', $id);
    $allFetchData = $builder->get()->getResultArray();

    //echo "<pre>"; print_r($allFetchData); echo "</pre>"; exit();

     $builderData = $db->table('clt_paid_capital');

    $builderData->select('
        clt_paid_capital.*, 
        cint_capital_details.cp_cap_rate, 
        capital_class_master.cp_cl_name, 
        capital_master.cp_name
    ');

    $builderData->join('cint_capital_details', 'cint_capital_details.cp_dt_id = clt_paid_capital.paid_cap_class');
    $builderData->join('capital_class_master', 'cint_capital_details.cp_cap_class = capital_class_master.cp_cl_id');
    $builderData->join('capital_master', 'capital_class_master.cp_id = capital_master.cp_id');

    $builderData->where('clt_paid_capital.cm_id', $clientId);

    $query = $builderData->get();
    $capitaldataMaster = $query->getResultArray();

   //echo "<pre>"; print_r($capitaldataMaster); echo "</pre>"; exit();

   $data = $db->table('ekm_shareh_qk_txn_certificate_wise_details as am');
   $data->select('am.*, sh.*, gm.*');
   $data->join('ekm_shareh_qk_txn as sh', 'sh.ekm_sh_txn_id = am.ekm_sh_txn_id', 'left');
   $data->join('ekm_shareholder_master as gm', 'gm.shm_id = sh.shm_id', 'left'); 
   $data->where('am.cm_id', $clientId);

   $certificatesData = $data->get()->getResultArray();

    
    //echo "<pre>"; print_r($allFetchData); echo "</pre>"; exit();

    $builderShare = $db->table('clt_paid_capital');
    $builderShare->selectSum('paid_no_shares');
    $builderShare->where('cm_id', $clientId);
    $queryShare = $builderShare->get();
    $resultShare = $queryShare->getRow();
    $totalShares = $resultShare->paid_no_shares ?? 0;



    $builder = $db->table('ekm_shareh_qk_txn_certificate_wise_details');
    $builder->selectSum('no_of_shares');
    $builder->where('cm_id', $clientId);
    $query = $builder->get();
    $result = $query->getRow();
    $totalTxnShares = $result->no_of_shares ?? 0;


    return view('shareholderMaster/shareholderEditTxn', [
        'clientData'        => $clientData,
        'shareholderData'   => $shareholderData,
        'capitalData'       => $capitalData,
        'capitalClassData'  => $capitalClassData,
        'allFetchData'      => $allFetchData,
        'capitaldataMaster' => $capitaldataMaster,
        'certificatesData'  => $certificatesData,
        'nomineeData'       => $nomineeData,
        'certificatesList' => $certificatesList,
        'totalTxnShares'   => $totalTxnShares,
        'totalShares'      => $totalShares


    ]);

   
}

public function addNominee() {
    $db = \Config\Database::connect();
    $data = [
        'ekm_sh_txn_id'    => $this->request->getPost('ekm_sh_txn_id'),
        'shn_nominee_name' => $this->request->getPost('nominee_name'),
        'shn_relation'     => $this->request->getPost('relation'),
        'shn_percentage'   => $this->request->getPost('percentage'),
        'created_at'       => date('Y-m-d H:i:s'),
        'mr_id'            => session()->get('usr_mr_id'),
        'cm_id'            => session()->get('selected_client_id')
    ];
    if ($db->table('ekm_shareholder_nominee_details')->insert($data)) {
        return $this->response->setJSON(['status' => 'success', 'message' => 'Nominee added successfully']);
    }
    return $this->response->setJSON(['status' => 'error', 'message' => 'Insert failed']);
}

public function updateNominee() {
    $db = \Config\Database::connect();
    $shn_id = $this->request->getPost('shn_id');
    $data = [
        'shn_nominee_name' => $this->request->getPost('nominee_name'),
        'shn_relation'     => $this->request->getPost('relation'),
        'shn_percentage'   => $this->request->getPost('percentage'),
        'updated_at'       => date('Y-m-d H:i:s')
    ];
    if ($db->table('ekm_shareholder_nominee_details')->where('shn_id', $shn_id)->update($data)) {
        return $this->response->setJSON(['status' => 'success', 'message' => 'Nominee updated successfully']);
    }
    return $this->response->setJSON(['status' => 'error', 'message' => 'Update failed']);
}


public function deleteNominee() {
    $db = \Config\Database::connect();
    $shn_id = $this->request->getPost('shn_id');
    if ($db->table('ekm_shareholder_nominee_details')->where('shn_id', $shn_id)->delete()) {
        return $this->response->setJSON(['status' => 'success', 'message' => 'Nominee deleted successfully']);
    }
    return $this->response->setJSON(['status' => 'error', 'message' => 'Delete failed']);
}

public function getCertificateList()
{
    $db = \Config\Database::connect();
    $id = $this->request->getPost('ekm_sh_txn_id'); // Or getVar() if passed via GET

    if (empty($id)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid ID']);
    }

    $certs = $db->table('ekm_shareh_qk_txn_certificate_wise_details')
        ->select('id, no_of_shares, shares_from, shares_to, certificate_no')
        ->where('ekm_sh_txn_id', $id)
        ->get()
        ->getResultArray();

    return $this->response->setJSON(['status' => 'success', 'data' => $certs]);
}


public function saveOrUpdate()
{
    $db = \Config\Database::connect();
    $id = $this->request->getPost('id');
    $data = [
        'ekm_sh_txn_id'  => $this->request->getPost('ekm_sh_txn_id'),
        'no_of_shares'   => $this->request->getPost('no_of_shares'),
        'shares_from'    => $this->request->getPost('shares_from'),
        'shares_to'      => $this->request->getPost('shares_to'),
        'certificate_no' => $this->request->getPost('certificate_no'),
        'mr_id'          => session()->get('usr_mr_id'),
        'created_at'     => date('Y-m-d H:i:s')
    ];

    if ($id) {
        $db->table('ekm_shareh_qk_txn_certificate_wise_details')->where('id', $id)->update($data);
    } else {
        $db->table('ekm_shareh_qk_txn_certificate_wise_details')->insert($data);
    }

    return $this->response->setJSON(['status' => 'success']);
}


public function delete()
{
    $id = $this->request->getPost('id');
    $db = \Config\Database::connect();
    $db->table('ekm_shareh_qk_txn_certificate_wise_details')->where('id', $id)->delete();
    return $this->response->setJSON(['status' => 'success']);
}






public function directorToShareholder()   
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
    }

    $input = $this->request->getJSON(true); 
    $dinRaw = $input['directorData'] ?? '';
    $dinList = array_filter(array_map('trim', explode(',', $dinRaw)));

    if (empty($dinList)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'No DINs received']);
    }

    $session   = session();
    $usrMrId   = $session->get('usr_mr_id');
    $clientId  = $session->get('selected_client_id');

    $db = \Config\Database::connect();
    $builderDirector = $db->table('ekm_director_master');
    $builderShareholder = $db->table('ekm_shareholder_master');

    $inserted = 0;
    $updated  = 0;

    foreach ($dinList as $din) {
        $director = $builderDirector->where([
            'dm_din' => $din,
            'mr_id'  => $usrMrId
        ])->get()->getRowArray();

        if ($director) {
            $shareholderData = [
                'cm_id'                  => $director['cm_id'],
                'shm_name'               => $director['dm_name'],
                'shm_nick_name'          => $director['dm_nick_name'],
                'shm_father_name'        => $director['dm_father_name'],
                'shm_mother_name'        => $director['dm_mother_name'],
                'shm_spouse_name'        => $director['dm_spouse_name'],
                'shm_pan'                => $director['dm_pan'],
                'shm_pan_doc'            => $director['dm_pan_doc'],
                'shm_dob'                => $director['dm_dob'],
                'shm_passport_no'        => $director['dm_passport_no'],
                'shm_passport_doc'       => $director['dm_passport_doc'],
                'shm_country_code'       => $director['dm_country_code'],
                'shm_contact_no'         => $director['dm_contact_no'],
                'shm_email'              => $director['dm_email'],
                'shm_nationality'        => $director['dm_nationality'],
                'shm_resedential_status' => $director['dm_resedential_status'],
                'shm_aadhar_card'        => $director['dm_aadhar_card'],
                'shm_aadhar_doc'         => $director['dm_aadhar_doc'],
                'shm_photo_path'         => $director['dm_photo_path'],
                'shm_plc_birth'          => $director['dm_plc_of_birth'],
                'shm_occu'               => $director['dm_occu'],
                'shm_boarding'           => $director['dm_boarding'],
                'shm_dl'                 => $director['dm_dl'],
                'shm_voter'              => $director['dm_voter_card'],
                'shm_gender'             => $director['dm_gender'],
                'shm_boarding_name'      => $director['dm_boarding_name'],
                'shm_din'                => $director['dm_din'],
                'mr_id'                  => $usrMrId,
                
            ];

            
            $existing = $builderShareholder
                        ->where('shm_din', $din)
                        ->where('mr_id', $usrMrId)
                        ->get()
                        ->getRow();

            if ($existing) {
                
                $builderShareholder
                    ->where('shm_id', $existing->shm_id)
                    ->update($shareholderData);
                $updated++;
            } else {
                
                $shareholderData['created_at'] = date('Y-m-d H:i:s');
                $builderShareholder->insert($shareholderData);
                $inserted++;
            }
        }
    }

    return $this->response->setJSON([
        'status'  => 'success',
        'message' => "$inserted inserted, $updated updated in shareholder master."
    ]);
}







}
