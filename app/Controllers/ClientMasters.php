<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;
use App\Models\PartyGroupMaster;
use App\Models\ClientTypeMaster;
use App\Models\ClientSeqmentMaster;
use App\Models\ClComplaince;
use App\Models\ClAdd;
use App\Models\ComplianceMaster;
use App\Models\ClBankDetails;
use App\Models\CompanyType;
use CodeIgniter\I18n\Time;
use App\Models\GstModel;
use App\Models\PanModel;
use App\Models\TanModel;
use App\Models\CinModel;
use App\Models\ClassOfCompany;
use App\Models\CategoryOfCompany;
use App\Models\SubCategoryOfCompany;
use App\Models\TypeOfIndustry;
use App\Models\GstDetails;
use ZipArchive;
use App\Models\PartyGroup;
use App\Models\PartyGroupSubMaster;
use App\Models\UsrLogin;
use App\Models\CountryMasterModel;


class ClientMasters extends BaseController
{

    public function index()
    {
        //
    }

    public function clearSelectedClientId()
{
   
   session()->remove('selected_company_name');

    return $this->response->setJSON(['status' => 'success']);
}


public function saveClientSelectionSession()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Direct access not allowed'
        ]);
    }

    $clientId     = $this->request->getPost('clientId');

    $companyName  = $this->request->getPost('companyName');

    if (empty($clientId) || empty($companyName)) 
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID and Company Name are required.'
        ]);
    }

    $clientModel = new ClientMaster();

    $clientData = $clientModel->find($clientId);
   

    if (!$clientData) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client not found.'
        ]);
    }

    $compTypeId = $clientData['cm_comp_type_id'] ?? null;

    if (empty($compTypeId)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Company type not set for selected client.'
        ]);
    }

    $session = session();

    $session->set('selected_client_id', $clientId);

    $session->set('selected_company_name', $companyName);

    $session->set('selected_company', $compTypeId); 

    session()->remove('selected_company_id');


    
    $clientDetails = $clientModel

        ->where('cm_id', $clientId)

        ->where('cm_comp_type_id', $compTypeId)

        ->first();


    return $this->response->setJSON([

        'success' => true,

        'message' => 'Client selection saved successfully',

        'data' => [
            'clientId'      => $clientId,

            'companyName'   => $companyName,

            'companyTypeId' => $compTypeId,

            'clientDetails' => $clientDetails
        ]
    ]);
}





public function loadClientData()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client access not allowed'
        ]);
    }

    $clientModel = new ClientMaster();
    $session = session();

    $compTypeId = $session->get('selected_company');
    $clientId = $this->request->getPost('clientId');

    if (empty($clientId)) {
        $session->remove('insert_client_id');

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID is missing'
        ]);
    }

    $clientCompanyType = $clientModel->find($clientId);

    if (!$clientCompanyType) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client not found'
        ]);
    }

    $clientCompanyTypeId = $clientCompanyType['cm_comp_type_id'];


    $clientData = $clientModel
        ->where('cm_id', $clientId)
        ->where('cm_comp_type_id', $compTypeId ?: $clientCompanyTypeId)
        ->first();



    if (!$clientData) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client data not found for this company type'
        ]);
    }

    $cmSegments = $clientData['cm_csm_id'];

    

    session()->set('insert_client_id', $clientId);
    

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Client data fetched successfully',
        'data' => [
            'clientId' => $clientId,
            'clientDetails' => $clientData,
        ]
    ]);
}





public function ClientTypeMasters()
{
   $companyModel = new CompanyType();


   session()->remove('selected_client_id');

   $clientModel = new ClientMaster();

   $session = session();

   $usrMrId = $session->get('usr_mr_id');

   $data = $companyModel->findAll();

   $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

    return view('ClientMaster/clientTypeMaster',
        [
         'data' => $data,
         'clientData' => $clientData 
        ]);
}



public function getSubCategories()
{
    $groupCategoryId = $this->request->getPost('group_category_id');

    if (!$groupCategoryId) 
    {
        return $this->response->setJSON([]);
    }
    
    $model = new PartyGroupSubMaster(); 

    $subCategories = $model->where('pt_gr_id',$groupCategoryId)->findAll();
    
    return $this->response->setJSON($subCategories);
}



public function showClientData()
{
    if ($this->request->isAJAX()) 
    {
        $clientId = $this->request->getPost('clientId');

        if (empty($clientId)) 
        {
            return $this->response->setJSON([

                'success' => false,

                'message' => 'Client ID is required.'
            ]);
        }

        $session = session();

        $usrMrId = $session->get('usr_mr_id');

        $clientModel = new \App\Models\ClientMaster();

        $currentClient = $clientModel

            ->where('mr_id', $usrMrId)

            ->where('cm_id', $clientId)

            ->first();

        $clientQuery = $clientModel->where('mr_id', $usrMrId);

        $clientQuery->where('cm_id !=', $clientId);

        $latestClients = $clientQuery

            ->orderBy('cm_id', 'DESC')

            ->limit(10)

            ->findAll();

        $clientList = [];

        if (!empty($currentClient))
         {
            $clientList[] = $currentClient;
        }
        $clientList = array_merge($clientList, $latestClients);

        
        if (!empty($clientList)) 
        {
            return $this->response->setJSON([
                'success' => true,
                'data'    => $clientList
            ]);
        } else 
        {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No client data found.'
            ]);
        }
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid request.'
        ]);
    }
}






   public function clientMasters()
{
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    

    $companyModel = new CompanyType();

    $companyTypes = $companyModel->findAll();

    $clientModel = new ClientMaster();

    $clientTypeModel = new ClientTypeMaster();
    
    $clientSeqmentModel = new ClientSeqmentMaster();

    $compMasterModel = new ComplianceMaster();

    $complianceModel = new ClComplaince();

    $classOfCompanyModel  = new ClassOfCompany();

    $categoryOfCompanyModel = new CategoryOfCompany();

    $subCategoryOfCompanyModel = new SubCategoryOfCompany();

    $typeOfIndustryModel = new TypeOfIndustry();

    $partyGroupModel = new PartyGroup();

    $countryModel = new CountryMasterModel();

    $countries = $countryModel->findAll();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $clientTypeData = $clientTypeModel->findAll();
    
    $clientSeqmentData = $clientSeqmentModel->findAll();

    $compData = $compMasterModel->findAll();

    $classOfCompanyData = $classOfCompanyModel->findAll();

    $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

    $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

    $typeOfIndustryData = $typeOfIndustryModel->findAll();

    $currentClient = null;

    $clientList = [];

    if (!empty($clientId)) 
    {

    $currentClient = $clientModel->where('mr_id', $usrMrId)->where('cm_id', $clientId)->first();

    }

    $clientQuery = $clientModel->where('mr_id', $usrMrId);

     if (!empty($clientId)) 
     {
       $clientQuery->where('cm_id !=', $clientId);
      }

     $latestClients = $clientQuery->orderBy('cm_id', 'DESC')->limit(10)->findAll();

     if (!empty($currentClient))
      {
       $clientList[] = $currentClient;
      }
    
    $clientList = array_merge($clientList, $latestClients);

    $partyGroupingModel = new PartyGroupMaster();

    $groupCateData = $partyGroupingModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();

    $builder = $db->table('ekm_party_group sm');

    $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

    $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

    $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

    $builder->where('sm.cm_id', $clientId);

    $partyGroupData = $builder->get()->getResultArray();

     

    $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

    $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');

    if (!empty($clientId)) 
    {
        $clientSelectedData = $clientModel->where('cm_id', $clientId)->first();

        if (!empty($clientSelectedData)) 
        {
            $partyGroupId  = $clientSelectedData['gm_pt_gr_id'] ?? null;

            $clientTypeId  = $clientSelectedData['ty_ct_tp_id'] ?? null;

            $seqmentTypeId = $clientSelectedData['csm_id'] ?? null;
        }
    }

            return view('ClientMaster/clientMaster', 
                [
                    'clientTypeData'         => $clientTypeData,
                    'clientSeqmentData'      => $clientSeqmentData,
                    'compData'               => $compData,
                    'clientData'             => $clientData,
                    'selectedComplianceIds'  => $selectedComplianceIds,
                    'classOfCompanyData'     => $classOfCompanyData,
                    'categoryOfCompanyData'  => $categoryOfCompanyData,
                    'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
                    'typeOfIndustryData'     => $typeOfIndustryData,
                    'clientList'             => $clientList,
                    'groupCateData'          => $groupCateData,
                    'partyGroupData'         => $partyGroupData,
                    'countries'             => $countries
        ]);

}


public function clientMastersLLP()
{
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    $companyModel = new CompanyType();

    $companyTypes = $companyModel->findAll();

    $clientModel = new ClientMaster();

    $clientTypeModel = new ClientTypeMaster();

    $partyGroupModel = new PartyGroup();

    $clientSeqmentModel = new ClientSeqmentMaster();

    $compMasterModel = new ComplianceMaster();

    $complianceModel = new ClComplaince();

    $classOfCompanyModel  = new ClassOfCompany();

    $categoryOfCompanyModel = new CategoryOfCompany();

    $subCategoryOfCompanyModel = new SubCategoryOfCompany();

    $typeOfIndustryModel = new TypeOfIndustry();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $clientTypeData = $clientTypeModel->findAll();

    $partyGroupData = $partyGroupModel->findAll();

    $clientSeqmentData = $clientSeqmentModel->findAll();

    $compData = $compMasterModel->findAll();

    $classOfCompanyData = $classOfCompanyModel->findAll();

    $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

    $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

    $typeOfIndustryData = $typeOfIndustryModel->findAll();

    $clientList = $clientModel->where('mr_id', $usrMrId)->orderBy('cm_id', 'DESC')->limit(10)->findAll();

    $partyGroupingModel = new PartyGroupMaster();

    $groupCateData = $partyGroupingModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();

    $builder = $db->table('ekm_party_group sm');

    $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

    $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

    $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

    $builder->where('sm.cm_id', $clientId);

    $partyGroupData = $builder->get()->getResultArray();

    $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

    $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');

    if (!empty($clientId))
     {
        $clientSelectedData = $clientModel->where('cm_id', $clientId)->first();

        if (!empty($clientSelectedData))
         {
            $partyGroupId  = $clientSelectedData['gm_pt_gr_id'] ?? null;

            $clientTypeId  = $clientSelectedData['ty_ct_tp_id'] ?? null;

            $seqmentTypeId = $clientSelectedData['csm_id'] ?? null;
        }
    }

    return view('ClientMaster/clientMasterLLP', [
            'clientTypeData'         => $clientTypeData,
            'clientSeqmentData'      => $clientSeqmentData,
            'compData'               => $compData,
            'clientData'             => $clientData,
            'selectedComplianceIds'  => $selectedComplianceIds,
            'classOfCompanyData'     => $classOfCompanyData,
            'categoryOfCompanyData'  => $categoryOfCompanyData,
            'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
            'typeOfIndustryData'     => $typeOfIndustryData,
            'clientList'             => $clientList,
            'groupCateData'          => $groupCateData,
            'partyGroupData'         => $partyGroupData
        ]);
}


public function clientMastersPartnership()
{
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    $companyModel = new CompanyType();

    $companyTypes = $companyModel->findAll();

    $clientModel = new ClientMaster();

    $clientTypeModel = new ClientTypeMaster();

    $partyGroupModel = new PartyGroup();

    $clientSeqmentModel = new ClientSeqmentMaster();

    $compMasterModel = new ComplianceMaster();

    $complianceModel = new ClComplaince();

    $classOfCompanyModel  = new ClassOfCompany();

    $categoryOfCompanyModel = new CategoryOfCompany();

    $subCategoryOfCompanyModel = new SubCategoryOfCompany();

    $typeOfIndustryModel = new TypeOfIndustry();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $clientTypeData = $clientTypeModel->findAll();

    $partyGroupData = $partyGroupModel->findAll();

    $clientSeqmentData = $clientSeqmentModel->findAll();

    $compData = $compMasterModel->findAll();

    $classOfCompanyData = $classOfCompanyModel->findAll();

    $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

    $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

    $typeOfIndustryData = $typeOfIndustryModel->findAll();

    $clientList = $clientModel->where('mr_id', $usrMrId)->orderBy('cm_id', 'DESC') ->limit(10)->findAll();

    $partyGroupingModel = new PartyGroupMaster();

    $groupCateData = $partyGroupingModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();

    $builder = $db->table('ekm_party_group sm');

    $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

    $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

    $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

    $builder->where('sm.cm_id', $clientId);

    $partyGroupData = $builder->get()->getResultArray();           

    $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

    $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');

    if (!empty($clientId)) 
    {
        $clientSelectedData = $clientModel->where('cm_id', $clientId)->first();

        if (!empty($clientSelectedData)) 
        {
            $partyGroupId  = $clientSelectedData['gm_pt_gr_id'] ?? null;

            $clientTypeId  = $clientSelectedData['ty_ct_tp_id'] ?? null;

            $seqmentTypeId = $clientSelectedData['csm_id'] ?? null;
        }
    }

    return view('ClientMaster/clientMasterPartnership', [
            'clientTypeData'         => $clientTypeData,
            'clientSeqmentData'      => $clientSeqmentData,
            'compData'               => $compData,
            'clientData'             => $clientData,
            'selectedComplianceIds'  => $selectedComplianceIds,
            'classOfCompanyData'     => $classOfCompanyData,
            'categoryOfCompanyData'  => $categoryOfCompanyData,
            'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
            'typeOfIndustryData'     => $typeOfIndustryData,
            'clientList'             => $clientList,
            'groupCateData'          => $groupCateData,
            'partyGroupData'         => $partyGroupData
        ]);
}


public function clientMastersProperitorship()
{
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    $companyModel = new CompanyType();

    $companyTypes = $companyModel->findAll();

    $clientModel = new ClientMaster();

    $clientTypeModel = new ClientTypeMaster();

    $partyGroupModel = new PartyGroup();

    $clientSeqmentModel = new ClientSeqmentMaster();

    $compMasterModel = new ComplianceMaster();

    $complianceModel = new ClComplaince();

    $classOfCompanyModel  = new ClassOfCompany();

    $categoryOfCompanyModel = new CategoryOfCompany();

    $subCategoryOfCompanyModel = new SubCategoryOfCompany();

    $typeOfIndustryModel = new TypeOfIndustry();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $clientTypeData = $clientTypeModel->findAll();

    $partyGroupData = $partyGroupModel->findAll();

    $clientSeqmentData = $clientSeqmentModel->findAll();

    $compData = $compMasterModel->findAll();

    $classOfCompanyData = $classOfCompanyModel->findAll();

    $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

    $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

    $typeOfIndustryData = $typeOfIndustryModel->findAll();

    $clientList = $clientModel->where('mr_id', $usrMrId)->orderBy('cm_id', 'DESC') ->limit(10)->findAll();

    $partyGroupingModel = new PartyGroupMaster();

    $groupCateData = $partyGroupingModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();

    $builder = $db->table('ekm_party_group sm');

    $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

    $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

    $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

    $builder->where('sm.cm_id', $clientId);

    $partyGroupData = $builder->get()->getResultArray();           
   
    $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

    $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');
    
    if (!empty($clientId)) {
        $clientSelectedData = $clientModel->where('cm_id', $clientId)->first();
        if (!empty($clientSelectedData)) {
            $partyGroupId  = $clientSelectedData['gm_pt_gr_id'] ?? null;
            $clientTypeId  = $clientSelectedData['ty_ct_tp_id'] ?? null;
            $seqmentTypeId = $clientSelectedData['csm_id'] ?? null;
        }
    }

    return view('ClientMaster/clientMasterProperitorship', [
            'clientTypeData'         => $clientTypeData,
            'clientSeqmentData'      => $clientSeqmentData,
            'compData'               => $compData,
            'clientData'             => $clientData,
            'selectedComplianceIds'  => $selectedComplianceIds,
            'classOfCompanyData'     => $classOfCompanyData,
            'categoryOfCompanyData'  => $categoryOfCompanyData,
            'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
            'typeOfIndustryData'     => $typeOfIndustryData,
            'clientList'             => $clientList,
            'groupCateData'          => $groupCateData,
            'partyGroupData'         => $partyGroupData
        ]);
}


public function clientMastersTrust()
{
    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $companyType = $session->get('selected_company');

    $companyModel = new CompanyType();

    $companyTypes = $companyModel->findAll();
    
    $clientModel = new ClientMaster();

    $clientTypeModel = new ClientTypeMaster();

    $partyGroupModel = new PartyGroup();

    $clientSeqmentModel = new ClientSeqmentMaster();

    $compMasterModel = new ComplianceMaster();

    $complianceModel = new ClComplaince();

    $classOfCompanyModel  = new ClassOfCompany();

    $categoryOfCompanyModel = new CategoryOfCompany();

    $subCategoryOfCompanyModel = new SubCategoryOfCompany();

    $typeOfIndustryModel = new TypeOfIndustry();

    $clientData = $clientModel->getClientsByMrId($usrMrId);

    $clientTypeData = $clientTypeModel->findAll();

    $partyGroupData = $partyGroupModel->findAll();

    $clientSeqmentData = $clientSeqmentModel->findAll();

    $compData = $compMasterModel->findAll();

    $classOfCompanyData = $classOfCompanyModel->findAll();

    $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

    $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

    $typeOfIndustryData = $typeOfIndustryModel->findAll();

    $clientList = $clientModel->where('mr_id', $usrMrId)->orderBy('cm_id', 'DESC') ->limit(10)->findAll();

    $partyGroupingModel = new PartyGroupMaster();
    
    $groupCateData = $partyGroupingModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();

    $builder = $db->table('ekm_party_group sm');

    $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

    $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

    $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

    $builder->where('sm.cm_id', $clientId);

    $partyGroupData = $builder->get()->getResultArray();


    
    
    $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

    $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');

   
    if (!empty($clientId)) {
        $clientSelectedData = $clientModel->where('cm_id', $clientId)->first();
        if (!empty($clientSelectedData)) {
            $partyGroupId  = $clientSelectedData['gm_pt_gr_id'] ?? null;
            $clientTypeId  = $clientSelectedData['ty_ct_tp_id'] ?? null;
            $seqmentTypeId = $clientSelectedData['csm_id'] ?? null;
        }
    }

    return view('ClientMaster/clientMasterTrust', [
            'clientTypeData'         => $clientTypeData,
            'clientSeqmentData'      => $clientSeqmentData,
            'compData'               => $compData,
            'clientData'             => $clientData,
            'selectedComplianceIds'  => $selectedComplianceIds,
            'classOfCompanyData'     => $classOfCompanyData,
            'categoryOfCompanyData'  => $categoryOfCompanyData,
            'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
            'typeOfIndustryData'     => $typeOfIndustryData,
            'clientList'             => $clientList,
            'groupCateData'          => $groupCateData,
            'partyGroupData'         => $partyGroupData
        ]);
}



public function getClientsDropdown()
{
    $clientId = $this->request->getPost('clientId');

    $session = session();

    $usrMrId = $session->get('usr_mr_id');

    $clientModel = new ClientMaster();


    $dataForClient = $clientModel->findAll($clientId);


    $compTypeId = $dataForClient['cm_comp_type_id'] ?? null;

    $clientData = $clientModel->where('mr_id', $usrMrId)->findAll();

    $session->set('selected_company', $compTypeId); 

    $session->set('selected_client_id', $clientId); 


    return $this->response->setJSON([
        'status' => 'success',
        'clientData' => $clientData,
    ]);
}





public function fetchUploadedFiles()
{
    $clientId = $this->request->getPost('clientId');

    $docType  = $this->request->getPost('docType');

    $gstId    = $this->request->getPost('gstId');

    if (empty($clientId)) 
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID is required.'
        ]);
    }

   
    $models = [
        'cin' => [new CinModel(), 'cl_cin_id'],

        'gst' => [new GstModel(), 'cl_gst_id'],

        'pan' => [new PanModel(), 'cl_pan_id'],

        'tan' => [new TanModel(), 'cl_tan_id'],
    ];

    if (!array_key_exists($docType, $models)) 
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid document type.'
        ]);
    }

    [$model, $idField] = $models[$docType];

    if ($docType === 'gst') 
    {
        
        if (empty($gstId))
         {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'GST ID is required for GST documents.'
            ]);
        }

        $files = $model->where('cm_id', $clientId)->where('gst_d_id', $gstId)->findAll();

    } else 
    {
       
        $files = $model->where('cm_id', $clientId)->findAll();
    }

    $fileList = [];

    foreach ($files as $file) {
        $fileList[] = [
            'id'   => $file[$idField],
            'name' => basename($file['doc_path']),
            'url'  => base_url($file['doc_path']),
        ];
    }

    return $this->response->setJSON([
        'success' => true,
        'files'   => $fileList,
    ]);
}








 public function clientMastersSave()
{
    $request = $this->request;

    if (!$request->isAJAX()) {

        return redirect()->back()->with('error', 'Invalid request.');
    }

    $clientId   = $request->getPost('clientId');

    $name       = trim($request->getPost('name'));

    $nick_name  = trim($request->getPost('nick_name'));

    $cin        = $request->getPost('cin');

    $seqmentType = $request->getPost('seqment_type');


    $clientType  = $request->getPost('client_type');

    $partyGroup  = $request->getPost('party_group');

    $compTypeId =  $request->getPost('compTypeId');

    $classType  = $request->getPost('classofCompany12');

    $cateType  = $request->getPost('cateofCompany');

    $subCateType  = $request->getPost('subCategory');
    
    $typeOfIndustry  = $request->getPost('typeofIndustry');

    

    if (empty($name)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please Fill Company Name...'
        ]);
    }

  

    $clientMasterModel = new ClientMaster();

  

    $session = session();

    $mr_id = $session->get('usr_mr_id');

    $compTypeId = $session->get('selected_company_id');

    $compType = $session->get('selected_company');



if (empty($clientId)) {
    $resolvedCompTypeId = $compTypeId ?? $compType;

    
    if ($resolvedCompTypeId != 5) {
        $cin = strtoupper(trim($cin));
       $existing = $clientMasterModel
    ->where([
        'cm_cin' => $cin,
        'cm_comp_type_id' => $resolvedCompTypeId,
        'mr_id' => $mr_id
    ])
    ->first();



        if ($existing) {
            if (in_array($resolvedCompTypeId, [1, 2])) {
                $message = 'CIN already exists! Choose another.';
            } elseif ($resolvedCompTypeId == 3) {
                $message = 'LLPIN already exists! Choose another.';
            } elseif (in_array($resolvedCompTypeId, [4, 6])) {
                $message = 'Registration Number already exists! Choose another.';
            } else {
                $message = 'Duplicate CIN/LLPIN/Registration No! Choose another.';
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => $message
            ]);
        }
    }

    
    $existingName = $clientMasterModel
        ->where('cm_name', $name)
        ->where('cm_comp_type_id', $resolvedCompTypeId)
        ->where('mr_id',$mr_id)
        ->first();

    if ($existingName) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client name already exists! Choose another.'
        ]);
    }
}


    $previousData = (!empty($clientId)) ? $clientMasterModel->find($clientId) : [];

   
    $cate1 = $request->getPost('cate_1') ?? ($previousData['cm_cate_1'] ?? null);
    $cate2 = $request->getPost('cate_2') ?? ($previousData['cm_cate_2'] ?? null);
    $cate3 = $request->getPost('cate_3') ?? ($previousData['cm_cate_3'] ?? null);

    $data = [
        'mr_id'             => $mr_id,
        'cm_name'           => $name,
        'cm_pan'            => strtoupper($request->getPost('pan')),
        'cm_tan'            => strtoupper($request->getPost('tan')),
        'cm_cin'            => $cin,
        'cm_mobile_no'      => $request->getPost('mobile'),
        'cm_email'          => $request->getPost('email'),
        'cm_credit_period'  => $request->getPost('creditPeriods'),
        'cm_contact_name'   => $request->getPost('contactName'),
        'cm_designation'    => $request->getPost('designation'),
        'cm_contact_no'     => $request->getPost('contactNo'),
        'cm_email_ids'      => $request->getPost('contactEmail'),
        'cm_country_code'   => $request->getPost('country_code'),
        'cm_std_code'       => $request->getPost('std_code'),
        'cm_csm_id'            => is_array($seqmentType) ? implode(',', $seqmentType) : $seqmentType,
        'coc_id'            => $classType ?? ($previousData['coc_id'] ?? null),
        'cc_id'             => $cateType ?? ($previousData['cc_id'] ?? null),
        'scc_id'            => $subCateType ?? ($previousData['scc_id'] ?? null),
        'toi_id'            => $typeOfIndustry ?? ($previousData['toi_id'] ?? null),
        'cm_cate_1'         => $cate1,
        'cm_cate_2'         => $cate2,
        'cm_cate_3'         => $cate3,
        'cm_comp_type_id'   => $compTypeId ?? $compType,
        'cm_roc'            => $request->getPost('clientRoc'),
        'cm_disposal_remark'=> $request->getPost('disposalRemarks'),
        'cm_having_share'    => $request->getPost('havingShare'),
        'cm_type_of_company'   => $request->getPost('typeofC'),
        'cm_date_of_incorporation' => $request->getPost('dateOfIncorporation')
    ];

    
 
 
 
  
    if (!empty($clientId) && $clientMasterModel->find($clientId)) {
        $clientMasterModel->update($clientId, $data);
        $lastClientMasterId = $clientId;
        $message = 'Changed save successfully!';
        

        
    } else {
        $clientMasterModel->insert($data);
        $lastClientMasterId = $clientMasterModel->insertID();
        $message = 'Client saved successfully!';
        session()->set('selected_client_id', $lastClientMasterId);

    }

    $this->insertClientCompliance($request, $lastClientMasterId, $mr_id);
    $this->insertPartyGroup($request, $lastClientMasterId, $mr_id);
    $this->saveAddDetailsApi($request, $lastClientMasterId, $mr_id);
    $this->chargesDetailsApi($request, $lastClientMasterId, $mr_id);
    $this->capitalDetails($request, $lastClientMasterId, $mr_id);
    $this->directorMasterDetailsApi($request,$lastClientMasterId, $mr_id);
    foreach (['gst', 'pan', 'tan', 'cin'] as $docType) {
    $request->setGlobal('post', array_merge($request->getPost(), ['uploadDocType' => $docType]));
    $this->insertUploadDocFile($request, $lastClientMasterId, $mr_id);
}
$session->remove('uploaded_documents');


    return $this->response->setJSON([
    'success' => true,
    'message' => $message,
    'clientId' => $lastClientMasterId
]);
}


private function capitalDetails($request, $lastClientMasterId, $mr_id)
{
    $paid_capital = $request->getPost('paid_capital');
    $auth_capital = $request->getPost('auth_capital');
    $cin          = $request->getPost('cin');

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_roc_capital_master');

    $data = [
        'roc_auth_capital' => $auth_capital,
        'roc_paid_capital' => $paid_capital,
        'mr_id'            => $mr_id,
        'cm_id'            => $lastClientMasterId,
        'updated_at'       => date('Y-m-d')
    ];


    // Check for existing record
    $existing = $builder->where('cm_id', $lastClientMasterId)->get()->getRowArray();

    if ($existing) {
        $builder->where('cm_id', $lastClientMasterId)->update($data);
    } else {
        $data['created_at'] = date('Y-m-d');
        $builder->insert($data);
    }
}



private function directorMasterDetailsApi($request, $lastClientMasterId, $mr_id)  
{
    $cin = $request->getPost('cin');
    $db  = \Config\Database::connect();

    $builderDirector = $db->table('ekm_director');
    $builderTxn      = $db->table('ekm_director_qk_txn');
    $builderMaster   = $db->table('ekm_director_master');

    // 🔴 Step 1: Delete old transactions and master records for the current client
    $existingMasters = $builderMaster
        ->select('dm_id')
        ->where('cm_id', $lastClientMasterId)
        ->where('mr_id', $mr_id)
        ->get()
        ->getResultArray();

    if (!empty($existingMasters)) {
        $dmIds = array_column($existingMasters, 'dm_id');

        // Delete transactions for these dm_ids
        $builderTxn
            ->whereIn('dm_id', $dmIds)
            ->where('cm_id', $lastClientMasterId)
            ->where('mr_id', $mr_id)
            ->delete();

        // Delete master records
        $builderMaster
            ->whereIn('dm_id', $dmIds)
            ->delete();

        log_message('debug', "Deleted old director_master and director_txn for client: $lastClientMasterId, mr_id: $mr_id");
    }

    // 🔄 Step 2: Fresh insert from ekm_director based on CIN
    $directorData = $builderDirector->where('ekm_cin', $cin)->get()->getResultArray();

    if (!empty($directorData)) {
        foreach ($directorData as $index => $director) {
            try {
                $din = isset($director['ekm_din']) ? strtoupper(trim($director['ekm_din'])) : '';
                if (empty($din)) {
                    log_message('debug', "[$index] Skipped due to empty DIN.");
                    continue;
                }

                $insertMasterData = [
                    'dm_din'     => $din,
                    'dm_name'    => $director['ekm_dr_name'],
                    'dm_dt_app'  => $director['ekm_dt_app'],
                    'dm_dt_res'  => ($director['ekm_dt_res'] === '1800-01-01' ? null : $director['ekm_dt_res']),
                    'dm_sur_din' => $director['ekm_sur_din'] ?? null,
                    'cm_id'      => $lastClientMasterId,
                    'mr_id'      => $mr_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $builderMaster->insert($insertMasterData);
                $newDmId = $db->insertID();

                // ➕ Insert into txn table
                $builderTxn->insert([
                    'dm_id'       => $newDmId,
                    'dm_app_date' => $insertMasterData['dm_dt_app'],
                    'dm_dt_res'   => $insertMasterData['dm_dt_res'],
                    'dm_sur_din'  => $insertMasterData['dm_sur_din'],
                    'cm_id'       => $lastClientMasterId,
                    'mr_id'       => $mr_id,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s')
                ]);

                log_message('debug', "[$index] Inserted new director and txn for DIN: $din");

            } catch (\Exception $e) {
                log_message('error', "[$index] Error for DIN: $din — " . $e->getMessage());
            }
        }
    } else {
        log_message('debug', "No director data found for CIN: $cin");
    }
}




private function chargesDetailsApi($request, $lastClientMasterId, $mr_id) 
{
    $db = \Config\Database::connect();
    $cin = $request->getPost('cin');

    try {
        $charges = $db->table('ekm_charge')
                      ->where('ekm_cin', $cin)
                      ->get()
                      ->getResultArray();

        if (!empty($charges)) {
            foreach ($charges as $charge) {
                try {
                    $dateOfCreation = $charge['ekm_date_of_creation'] ?? null;
                    $modDate        = $charge['ekm_date_of_modification'] ?? null;

                   
                    if ($modDate === '1800-01-01' || empty($modDate)) {
                        $dateOfSatisfaction = $dateOfCreation;
                        $lastAction = 'Creation';
                    } else {
                        $dateOfSatisfaction = $modDate;
                        $lastAction = 'Modification';
                    }

                   
                    $amount = isset($charge['ekm_charge_amount']) && is_numeric($charge['ekm_charge_amount'])
                        ? (float)$charge['ekm_charge_amount']
                        : null;

                    $data = [
                        'cm_id'             => $lastClientMasterId,
                        'mr_id'             => $mr_id,
                        'last_action'       => $lastAction,
                        'security'          => $charge['ekm_assets_under_charge'] ?? null,
                        'amount'            => $amount,
                        'date_creation'     => $dateOfCreation,
                        'date_satisfaction' => $dateOfSatisfaction,
                        'status'            => $charge['ekm_status'] ?? null,
                    ];

                    
                    $existing = $db->table('ekm_client_charges_details')
                                   ->where([
                                       'cm_id'         => $lastClientMasterId,
                                       'date_creation' => $dateOfCreation,
                                       'amount'        => $amount,
                                   ])
                                   ->get()
                                   ->getRow();

                    if ($existing && isset($existing->id)) {
                        
                        $db->table('ekm_client_charges_details')
                           ->where('id', $existing->id)
                           ->update($data);
                    } else {
                        
                        $db->table('ekm_client_charges_details')->insert($data);
                    }

                } catch (\Exception $e) {
                    log_message('error', 'Charge insert/update failed (inside loop): ' . $e->getMessage());
                }
            }
        } else {
            log_message('debug', "No charges found for CIN: $cin and Client Id: $lastClientMasterId");
        }

    } catch (\Exception $e) {
        log_message('error', 'Charge processing failed (outer): ' . $e->getMessage());
    }
}


private function insertPartyGroup($request, $lastClientMasterId, $mr_id)
{
    $model = new PartyGroup();

    $category = $request->getPost('group_category');
    $subCategory = $request->getPost('sub_category');

  
    if (!empty($category) && !empty($subCategory)) {

        $data = [
            'pt_gr_id'      => $category,
            'pt_gr_sub_id'  => $subCategory,
            'cm_id'         => $lastClientMasterId,
            'mr_id'         => $mr_id
        ];

        if ($model->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Party Group Created Successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Party Group Create Failed.',
            ]);
        }

    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Group Category and Sub Category are required.',
        ]);
    }
}



public function savePartyGroupData()
{
    $model = new PartyGroup();

    $request = service('request');

    $session = session();

    $mrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $category = $request->getPost('category');

    $subCategory = $request->getPost('subCategory');
  
    if (!empty($category) && !empty($subCategory)) {

        $data = [
            'pt_gr_id'      => $category,
            'pt_gr_sub_id'  => $subCategory,
            'cm_id'         => $lastClientMasterId,
            'mr_id'         => $mr_id
        ];

        if ($model->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Party Group Created Successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Party Group Create Failed.',
            ]);
        }

    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Group Category and Sub Category are required.',
        ]);
    }
}






private function insertGstDetails($request, $lastClientMasterId, $mr_id)
{
    $gstModel = new GstDetails();

    $gstState = $request->getPost('gstState1');
    $gstin = $request->getPost('gstin1');
    $gstTypes = $request->getPost('gstTypes1');
    $gstAddressOfPremises = $request->getPost('gstAddressOfPremises1');
    $authPerson = $request->getPost('gstAuthPerson1');
    $authMobile = $request->getPost('gstAuthMobile1');


    if (!empty($gstState) && is_array($gstState)) {
        foreach ($gstState as $i => $state) {
           
            $data = [
                'gst_d_state'                     => $state,
                'gst_d_gstin'                     => $gstin[$i] ?? '',
                'gst_d_type_of_gst'               => $gstTypes[$i] ?? '',
                'gst_d_address_of_premises'       => $gstAddressOfPremises[$i] ?? '',
                'gst_d_auth_person'               => $authPerson[$i] ?? '',
                'gst_d_auth_mobile_no'            => $authMobile[$i] ?? '',
                'cm_id'                           => $lastClientMasterId,
                'mr_id'                           => $mr_id
            ];

            

            if (!$gstModel->insert($data)) {
                log_message('error', 'Failed to insert gst details: ' . print_r($gstModel->errors(), true));
                return false;
            }
        }
        return true;
    }

    return false; 
}


public function showGstDetails()
{
    $clientId = $this->request->getPost('clientId');

    if ($clientId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'client' => null,  
        ]);
    }

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID not received.'
        ]);
    }

    $gstModel = new GstDetails();

    $gstData = $gstModel->where('cm_id',$clientId)->findAll();

   
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'GST Details',
        'data' => $gstData,
    ]);
}



public function saveGstDetails()
{
    $session = session();

    $usrMrId  = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $data = [
        'gst_d_state'                => $this->request->getPost('gstState'),
        'gst_d_gstin'                => $this->request->getPost('gstin'),
        'gst_d_type_of_gst'          => $this->request->getPost('gstTypes'),
        'gst_d_address_of_premises'  => $this->request->getPost('gstAddress'),
        'gst_d_auth_person'          => $this->request->getPost('gstAuthPerson'),
        'gst_d_auth_mobile_no'       => $this->request->getPost('gstAuthMobile'),
        'gst_d_country_code'         => $this->request->getPost('gstCountryCode'),
        'gst_d_add_effective_date'   => $this->request->getPost('addEffectiveDate'),
        'gst_d_add_heading_of_add'   => $this->request->getPost('addHeadingOfAddress'),
        'gst_d_add_1'                => $this->request->getPost('addAddress1'),
        'gst_d_add_2'                => $this->request->getPost('addAddress2'),
        'gst_d_add_pin_code'         => $this->request->getPost('addPincode'),
        'gst_d_add_country'          => $this->request->getPost('addCountry'),
        'gst_d_add_district'         => $this->request->getPost('addDistrict'),
        'gst_d_add_city'             => $this->request->getPost('addCity'),
        'gst_d_add_state'            => $this->request->getPost('addState'),
        'gst_d_registered_mobile'    => $this->request->getPost('addRegisteredMobile'),
        'gst_d_registered_mail'      => $this->request->getPost('addRegisteredMail'),
        'gst_d_registered_address'   => $this->request->getPost('addRegisteredAddress'),
        'cm_id'                      => $clientId,
        'mr_id'                      => $usrMrId,
    ];

     

    $model = new \App\Models\GstDetails();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'GST Details Saved Successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save GST details.',
            'errors'  => $model->errors() // Optional: show validation errors
        ]);
    }
}



public function updateGstDetails() 
{
    $gstId = $this->request->getPost('gstId');

    $data = [
        'gst_d_state'                => $this->request->getPost('gstState'),
        'gst_d_gstin'                => $this->request->getPost('gstin'),
        'gst_d_type_of_gst'          => $this->request->getPost('gstTypes'),
        'gst_d_address_of_premises'  => $this->request->getPost('gstAddress'),
        'gst_d_auth_person'          => $this->request->getPost('gstAuthPerson'),
        'gst_d_auth_mobile_no'       => $this->request->getPost('gstAuthMobile'),
        'gst_d_registered_mobile_no' => $this->request->getPost('registeredMobile'),
        'gst_d_registered_email'     => $this->request->getPost('registeredMail'),
        'gst_d_registered_address'   => $this->request->getPost('registeredAddress'),
        'gst_d_add_effective_date'   => $this->request->getPost('addEffective'),
        'gst_d_add_heading_of_add'   => $this->request->getPost('addHeading'),
        'gst_d_add_1'                => $this->request->getPost('addAddress1'),
        'gst_d_add_2'                => $this->request->getPost('addAddress2'),
        'gst_d_add_pin_code'         => $this->request->getPost('addPincode'),
        'gst_d_add_country'          => $this->request->getPost('addCountry'),
        'gst_d_add_district'         => $this->request->getPost('addDistrict'),
        'gst_d_add_city'             => $this->request->getPost('addCity'),
        'gst_d_add_state'            => $this->request->getPost('addState')
    ];

    $model = new \App\Models\GstDetails();
    $gstData = $model->find($gstId);

    if ($gstData) {
        $clientId = $gstData['cm_id'];

        if ($model->update($gstId, $data)) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'GST details updated successfully.',
                'clientId' => $clientId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update GST details.',
                'errors'  => $model->errors() // optional: shows model validation errors
            ]);
        }
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'GST details not found.',
        ]);
    }
}



// Delete Gst


public function deleteGst()
{
    $gstId = $this->request->getPost('gstId');

    $model = new GstDetails(); 

    $gstData = $model->find($gstId);

    if ($gstData) {
        $clientId = $gstData['cm_id'];
        $model->delete($gstId);
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Deleted successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gst Details not found.',

        ]);
    }
}


public function deleteParty()
{
    $partyId = $this->request->getPost('partyId');

    $model = new PartyGroup(); 

    $partyData = $model->find($partyId);


    if ($partyData) {
        $clientId = $partyData['cm_id'];
        $model->delete($partyId);
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Deleted successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Party Grouping not found.',

        ]);
    }
}






private function insertClientAddress($request, $lastClientMasterId, $mr_id)
{
    $clAddModel = new \App\Models\ClAdd();

    $headingOfAddressList = $request->getPost('heading_of_address');
    $add1List = $request->getPost('add1');
    $add2List = $request->getPost('add2');
    $add3List = $request->getPost('add3');
    $cityList = $request->getPost('city');
    $districtList = $request->getPost('district');
    $stateList = $request->getPost('state');
    $countryList = $request->getPost('country');
    $pinList = $request->getPost('pin_code');
    $registeredList = $request->getPost('registered');

    $batchData = [];
    $isRegisteredAddressPresent = false;

    if (!empty($add1List) && is_array($add1List)) {
        foreach ($add1List as $i => $add1) {
            if (
                empty($add1) &&
                empty($stateList[$i]) &&
                empty($pinList[$i]) &&
                empty($headingOfAddressList[$i])
            ) {
                continue;
            }

            $isRegistered = isset($registeredList[$i]) ? 1 : 0;

            if ($isRegistered) {
                $isRegisteredAddressPresent = true;
            }

            $batchData[] = [
                'cl_add_heading_of_address' => $headingOfAddressList[$i] ?? '',
                'cl_add_1'                  => $add1,
                'cl_add_2'                  => $add2List[$i] ?? '',
                'cl_add_3'                  => $add3List[$i] ?? '',
                'cl_add_city'              => $cityList[$i] ?? '',
                'cl_add_district'          => $districtList[$i] ?? '',
                'cl_state'                  => $stateList[$i] ?? '',
                'cl_add_country'            => $countryList[$i] ?? '',
                'cl_pin_code'               => $pinList[$i] ?? '',
                'cl_add_registered'         => $isRegistered,
                'cm_id'                     => $lastClientMasterId,
                'mr_id'                     => $mr_id
            ];
        }

        
        if ($isRegisteredAddressPresent) {
            $clAddModel
                ->where('cm_id', $lastClientMasterId)
                ->set(['cl_add_registered' => 0])
                ->update();
        }

        if (!empty($batchData)) {
            if (!$clAddModel->insertBatch($batchData)) {
                log_message('error', 'Failed to insert address batch: ' . print_r($clAddModel->errors(), true));
                return false;
            }
            return true;
        }
    }

    return false;
}










private function insertClientCompliance($request, $cm_id, $mr_id)
{
    $newComplianceIds = $request->getPost('compliance_ids'); 

    $complianceModel = new \App\Models\ClComplaince();

    $existingCompliance = $complianceModel->where('cm_id', $cm_id)->findAll();

    $existingIds = array_column($existingCompliance, 'cl_comp_m_id');

    $newComplianceIds = is_array($newComplianceIds) ? $newComplianceIds : [];

    $existingIds = array_map('intval', $existingIds);

    $newComplianceIds = array_map('intval', $newComplianceIds);

    $toInsert = array_diff($newComplianceIds, $existingIds);

    $toDelete = array_diff($existingIds, $newComplianceIds);

    foreach ($toInsert as $cpl_id) {
        $data = [
            'cl_comp_m_id' => $cpl_id,
            'cm_id'        => $cm_id,
            'mr_id'        => $mr_id
        ];

        if (!$complianceModel->insert($data)) {
            log_message('error', 'Compliance Insert Failed: ' . json_encode($complianceModel->errors()));
        }
    }

    if (!empty($toDelete)) {
        $complianceModel
            ->where('cm_id', $cm_id)
            ->whereIn('cl_comp_m_id', $toDelete)
            ->delete();
    }
}



















private function insertBankDetails($request, $lastClientMasterId, $mr_id)
{
    $bankNames = $request->getPost('bank_name');
    $bankHolders = $request->getPost('bank_h_name');
    $bankAccounts = $request->getPost('bank_account_no');
    $bankIFSCs = $request->getPost('bank_ifsc_code');
    $bankBranches = $request->getPost('bank_address');
    $bankTypeOfAc = $request->getPost('bank_type_of_account');
    $bankOpeningDate = $request->getPost('bank_opening_date');
    $bankChosingDate = $request->getPost('bank_chosing_date');

    if (!empty($bankNames) && is_array($bankNames)) {
        $bankModel = new ClBankDetails();

        foreach ($bankNames as $index => $bankName) {
            if (!empty($bankName)) {
                $bankData = [
                    'clb_bnk_name'       => $bankName,
                    'clb_bnk_h_name'     => $bankHolders[$index] ?? '',
                    'clb_bnk_account_no' => $bankAccounts[$index] ?? '',
                    'clb_bnk_ifsc_code'  => $bankIFSCs[$index] ?? '',
                    'clb_bnk_branch'     => $bankBranches[$index] ?? '',
                    'clb_bnk_type_of_ac'     => $bankTypeOfAc[$index] ?? '',
                    'clb_bnk_opening_date'     => $bankOpeningDate[$index] ?? '',
                    'clb_bnk_chosing_date'     => $bankChosingDate[$index] ?? '',
                    'cm_id'              => $lastClientMasterId,
                    'mr_id'              => $mr_id,
                ];

                if (!$bankModel->insert($bankData)) {
                    log_message('error', 'Bank Insert Error (index ' . $index . '): ' . json_encode($bankModel->errors()));
                }
            }
        }
    }
}






public function uploadDocFile()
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

   
    $existingUploads = $session->get('uploaded_documents') ?? [];
    $allFiles = array_merge($existingUploads, $savedFiles);
    $session->set('uploaded_documents', $allFiles);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Files uploaded and session saved successfully.',
        'files'   => $allFiles
    ]);
}




private function insertUploadDocFile($request, $lastClientMasterId, $mr_id)
{
    $session = session();
    $clientId = $lastClientMasterId; 
    $uploadDocType = $request->getPost('uploadDocType');
    $files = $session->get('uploaded_documents');

    if (empty($files) || !is_array($files)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files found in session.'
        ]);
    }

    
    $uploadedFiles = array_filter($files, function ($file) use ($uploadDocType) {
        return $file['uploadDocType'] === $uploadDocType;
    });

    if (empty($uploadedFiles)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files for specified document type.'
        ]);
    }

    $uploadPath = FCPATH . 'images/clients/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    try {
        if ($uploadDocType === 'gst') {
            $gst_d_id = $request->getPost('gst_d_id');
            if (!$gst_d_id) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Missing GST detail ID.'
                ]);
            }

            $gstDocModel = new \App\Models\GstModel();

            foreach ($uploadedFiles as $file) {
                $tempPath = FCPATH . $file['file_path'];
                $finalName = basename($file['file_path']);
                $finalPath = $uploadPath . $finalName;

                if (!file_exists($tempPath)) {
                    continue; 
                }

                if (!copy($tempPath, $finalPath)) {
                    continue; 
                }

                $relativePath = 'images/clients/' . $finalName;

                $docData = [
                    'doc_path'        => $relativePath,
                    'doc_upload_date' => date('Y-m-d'),
                    'cm_id'           => $clientId,
                    'mr_id'           => $mr_id,
                    'gst_d_id'        => $gst_d_id
                ];

                if (!$gstDocModel->insert($docData)) {
                    log_message('error', 'GST doc insert failed: ' . json_encode($docData));
                }
            }
        } else {
            $model = match ($uploadDocType) {
                'pan' => new \App\Models\PanModel(),
                'tan' => new \App\Models\TanModel(),
                'cin' => new \App\Models\CinModel(),
                default => null
            };

            if (!$model) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid document type.'
                ]);
            }

            foreach ($uploadedFiles as $file) {
                $tempPath = FCPATH . $file['file_path'];
                $finalName = basename($file['file_path']);
                $finalPath = $uploadPath . $finalName;

                if (!file_exists($tempPath)) {
                    continue;
                }

                if (!copy($tempPath, $finalPath)) {
                    continue;
                }

                $relativePath = 'images/clients/' . $finalName;

                $docData = [
                    'doc_path'        => $relativePath,
                    'doc_upload_date' => date('Y-m-d'),
                    'cm_id'           => $clientId,
                    'mr_id'           => $mr_id
                ];

                if (!$model->insert($docData)) {
                    log_message('error', strtoupper($uploadDocType) . ' doc insert failed: ' . json_encode($docData));
                    $session->remove('uploaded_documents');
                }
            }
        }

        return $this->response->setJSON([

            'success' => true,
            'message' => 'Files copied and saved to database successfully.'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Doc upload DB insert failed: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}



public function uploadDocFileUpdate()
{
       $request = service('request');
    $session = session();

    $clientId = $session->get('selected_client_id');
    $uploadDocType = $request->getPost('uploadDocType');
    $mr_id = $session->get('usr_mr_id');
    $files = $request->getFiles();

    if (empty($files['uploadDocFile'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No files received for upload.'
        ]);
    }

    $uploadPath = FCPATH . 'images/clients/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $uploadedFiles = $files['uploadDocFile'];
    if (!is_array($uploadedFiles)) {
        $uploadedFiles = [$uploadedFiles];
    }

    try {
        if ($uploadDocType === 'gst') {
            $gst_d_id = $request->getPost('gst_d_id'); 

            if (!$gst_d_id) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Missing GST detail ID.'
                ]);
            }

            $gstDocModel = new \App\Models\GstModel();

            foreach ($uploadedFiles as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getClientName();
                    $extension = $file->getClientExtension();
                    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                    $shortName = strlen($baseName) > 10 ? substr($baseName, 0, 10) : $baseName;
                    $timestamp = time();
                    $finalName = $shortName . '.' . $extension;

                    $file->move($uploadPath, $finalName);
                    $relativePath = 'images/clients/' . $finalName;

                    $docData = [
                        'doc_path'        => $relativePath,
                        'doc_upload_date' => date('Y-m-d'),
                        'cm_id'           => $clientId,
                        'mr_id'           => $mr_id,
                        'gst_d_id'        => $gst_d_id
                    ];

                   
                    $gstDocModel->insert($docData);
                }
            }
        } else {
            
            $model = null;
            switch ($uploadDocType) {
                case 'pan':
                    $model = new \App\Models\PanModel();
                    break;
                case 'tan':
                    $model = new \App\Models\TanModel();
                    break;
                case 'cin':
                    $model = new \App\Models\CinModel();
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
                    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                    $shortName = strlen($baseName) > 10 ? substr($baseName, 0, 10) : $baseName;
                    $timestamp = time();
                    $finalName =  $shortName . '.' . $extension;

                    $file->move($uploadPath, $finalName);
                    $relativePath = 'images/clients/' . $finalName;

                    $docData = [
                        'doc_path'        => $relativePath,
                        'doc_upload_date' => date('Y-m-d'),
                        'cm_id'           => $clientId,
                        'mr_id'           => $mr_id
                    ];

                    $model->insert($docData);
                }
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








public function deleteUploadedFile()
{
    try {
        $request = $this->request;

        $fileIds = $request->getPost('fileIds'); // Can be array or single
        $clientId = $request->getPost('clientId');
        $docType = strtolower($request->getPost('docType'));

        if (empty($fileIds) || !$clientId || !$docType) {
            log_message('error', 'Missing parameters: fileIds, clientId, docType');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required parameters.'
            ]);
        }

        $models = [
            'gst' => ['model' => new GstModel(), 'id_col' => 'cl_gst_id'],
            'pan' => ['model' => new PanModel(), 'id_col' => 'cl_pan_id'],
            'tan' => ['model' => new TanModel(), 'id_col' => 'cl_tan_id'],
            'cin' => ['model' => new CinModel(), 'id_col' => 'cl_cin_id']
        ];

        if (!isset($models[$docType])) {
            log_message('error', "Invalid docType provided: $docType");
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid document type.'
            ]);
        }

        $model = $models[$docType]['model'];
        $idColumn = $models[$docType]['id_col'];

        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }

        $errors = [];
        $successCount = 0;

        foreach ($fileIds as $fileId) {
            $file = $model->where($idColumn, $fileId)->where('cm_id', $clientId)->first();

            if (!$file) {
                $errors[] = "File not found for fileId: $fileId";
                continue;
            }

            $filePath = FCPATH . $file['doc_path'];

            if (file_exists($filePath)) {
                if (!@unlink($filePath)) {
                    log_message('error', "Failed to delete file: $filePath");
                } else {
                    log_message('info', "Deleted file from disk: $filePath");
                }
            } else {
                log_message('warning', "File not found on disk: $filePath");
            }

            $deleted = $model->where($idColumn, $fileId)->where('cm_id', $clientId)->delete();

            if ($deleted) {
                log_message('info', "Deleted DB record for fileId: $fileId");
                $successCount++;
            } else {
                $errors[] = "Failed to delete DB record for fileId: $fileId";
            }
        }

        if (!empty($errors)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Partial success. {$successCount} deleted. Issues: " . implode('; ', $errors)
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "All selected files deleted successfully."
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





public function saveComp()
{
    $request = $this->request;
    $complianceId = $request->getPost('compMasterId');
    $clientId     = $request->getPost('clientId');
    $session      = session();
    $mr_id        = $session->get('usr_mr_id');

    if (empty($complianceId) || empty($clientId)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Missing compliance or client ID.'
        ]);
    }

    $complianceModel = new \App\Models\ClComplaince(); 
    $complianceData = [
        'cl_comp_m_id' => $complianceId,
        'cm_id'        => $clientId,
        'mr_id'        => $mr_id
    ];

    if ($complianceModel->insert($complianceData)) {
        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Compliance saved successfully.',
            'clientId'  => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save compliance.'
        ]);
    }
}














public function saveBankDetails()
{

    $session = session();

    $usrMrId  = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $bankModel = new \App\Models\ClBankDetails();

     $data = [
        'clb_bnk_h_name'       => $this->request->getPost('bankHolderName'),
        'clb_bnk_account_no'       => $this->request->getPost('bankAccount'),
        'clb_bnk_ifsc_code'       => $this->request->getPost('bankIFSC'),
        'clb_bnk_name'       => $this->request->getPost('bankName'),
        'clb_bnk_branch'    => $this->request->getPost('bankBranch'),
        'clb_bnk_type_of_ac'       => $this->request->getPost('bankTypeofAc'),
        'clb_bnk_opening_date'       => $this->request->getPost('bankOpeningDate'),
        'clb_bnk_chosing_date'    => $this->request->getPost('bankChosingDate'),
        'cm_id'                  => $clientId,
        'mr_id'                  => $usrMrId
       
    ];
    
    if ($bankModel->insert($data)) {
        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Bank Details Saved Successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save bank details.'
        ]);
    }
}





















public function showAddDetails() 
{
    $clientId = $this->request->getPost('clientId');

    if ($clientId == null) {
        return $this->response->setJSON([
            'success' => true,
            'client' => null,
        ]);
    }

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID not received.'
        ]);
    }

    $clAddModel = new ClAdd();

    
    $clAddData = $clAddModel
        ->where('cm_id', $clientId)
        ->orderBy('cl_add_registered', 'DESC') 
        ->orderBy('updated_at', 'DESC') 
        ->findAll();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Address Details',
        'data' => $clAddData,
    ]);
}
















public function showCompliance()
{

    $clientId = $this->request->getPost('clientId');  

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID not provided.'
        ]);
    }

    $clCompModel = new ClComplaince();

    try {
        $clCompData = $clCompModel
            ->select('ekm_cl_complaince.*, ekm_compliance_master.cl_comp_name as compliance_name')
            ->join('ekm_compliance_master', 'ekm_compliance_master.cl_comp_m_id = ekm_cl_complaince.cl_comp_m_id', 'left')
            ->where('ekm_cl_complaince.cm_id', $clientId)
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $clCompData
        ]);
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
















public function showBankDetails()
{
    $clientId = $this->request->getPost('clientId');



    if ($clientId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'client' => null,  
        ]);
    }

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID not received.'
        ]);
    }
      
    $clBankModel = new ClBankDetails();

    $clBankData = $clBankModel->where('cm_id',$clientId)->findAll();
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Bank Details',
        'data' => $clBankData,
    ]);
}
















public function deleteAdd() 
{
    $addressId = $this->request->getPost('addressId');
    $model = new ClAdd(); 

    $address = $model->find($addressId);

    if (!$address) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Address not found.'
        ]);
    }

    $clientId = $address['cm_id'];

    
    if ($address['cl_add_registered'] == 1) {
       
        $otherRegistered = $model
            ->where('cm_id', $clientId)
            ->where('cl_add_registered', 1)
            ->where('cl_add_id !=', $addressId)
            ->countAllResults();

        if ($otherRegistered == 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please Make Another Address as Registered Office Before Deleting This Address.'
            ]);
        }
    }

    
    $model->delete($addressId);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Address deleted successfully.',
        'clientId' => $clientId
    ]);
}


















public function deleteBank()
{
    $bankId = $this->request->getPost('bankId');

    $model = new ClBankDetails(); 

    $bankDetails = $model->find($bankId);

    if ($bankDetails) {
        $clientId = $bankDetails['cm_id'];
        $model->delete($bankId);
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Bank Details Deleted successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Bank Details not Found.',

        ]);
    }
}













public function deleteComp()
{
    $compId = $this->request->getPost('compId');

    $model = new ClComplaince(); 

    $compData = $model->find($compId);

    if ($compData) {
        $clientId = $compData['cm_id'];

        $model->delete($compData);

        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Complaince Deleted successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Complaince not Found.',

        ]);
    }
}

// Add Address


 public function saveAddDetails()
{
    $session = session();

    $usrMrId  = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $registered = $this->request->getPost('isRegistered') ? 1 : 0;

    
    $data = [
        'cl_add_heading_of_address' => $this->request->getPost('headingAddress'),
        'cl_add_1'                  => $this->request->getPost('add1'),
        'cl_add_2'                  => $this->request->getPost('add2'),
        'cl_add_3'                  => $this->request->getPost('add3'),
        'cl_add_city'               => $this->request->getPost('city'),
        'cl_add_district'           => $this->request->getPost('district'),
        'cl_state'                  => $this->request->getPost('state'),
        'cl_add_country'            => $this->request->getPost('country'),
        'cl_pin_code'               => $this->request->getPost('pinCode'),
        'cl_add_date'               => $this->request->getPost('date'),
        'cl_add_registered'         => $registered,
        'cm_id'                     => $clientId,
        'mr_id'                     => $usrMrId
    ];

   
    if (empty($data['cl_add_1']) || empty($data['cl_state']) || empty($data['cl_pin_code'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Address 1, State, and Pin Code are required.'
        ]);
    }

    $model = new \App\Models\ClAdd();

    
    if ($registered == 1) {
        $model->where('cm_id', $clientId)->set(['cl_add_registered' => 0])->update();
    }

   
    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Address saved successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save address.'
        ]);
    }
}



private function saveAddDetailsApi($request, $lastClientMasterId, $mr_id)
{
    $fullAddress = $request->getPost('api_address');


    $db = \Config\Database::connect();
    $builderCountry = $db->table('ekm_country_name_list');
    $builderState = $db->table('ekm_state_name_list');

    preg_match('/\b\d{6}\b/', $fullAddress, $pincodeMatch);
    $pincode = $pincodeMatch[0] ?? null;

    $stateCode = null;
    if ($pincode) {
        preg_match('/([A-Z]{2})\s+' . preg_quote($pincode) . '/', $fullAddress, $stateMatch);
        $stateCode = $stateMatch[1] ?? null;
    }

    preg_match('/([A-Z]{2,3})\s*$/', $fullAddress, $countryMatch);
    $country = $countryMatch[1] ?? null;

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


    
    $data = [
        'cl_add_1'          => $address ?: null,
        'cl_add_2'          => null,
        'cl_add_3'          => null,
        'cl_add_city'       => null,
        'cl_add_district'   => $district ?: null,
        'cl_state'          => $stateName ?: null,
        'cl_pin_code'       => $pincode ?: null,
        'cl_add_country'    => $countryName ?: null,
        'cl_add_registered' => 1,
        'cm_id'             => $lastClientMasterId,
        'mr_id'             => $mr_id,
        'updated_at'        => date('Y-m-d H:i:s'),
    ];

  

   
    if (empty($data['cl_add_1']) || empty($data['cl_state']) || empty($data['cl_pin_code'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Address, State, and Pincode are required.'
        ]);
    }

   
    $model = new \App\Models\ClAdd();
    $existing = $model->where('cm_id', $lastClientMasterId)->first();

    if ($existing) {
        $model->update($existing['cl_add_id'], $data);
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        $model->insert($data);
    }

    return $this->response->setJSON([
        'success'  => true,
        'message'  => 'Address saved successfully.',
        'clientId' => $lastClientMasterId
    ]);
}










// UPDATE ADDRESS DETAILS

   public function updateAddDetails()
{
    $addId = $this->request->getPost('addId');

    $data = [
        'cl_add_1'       => $this->request->getPost('add1'),
        'cl_add_2'       => $this->request->getPost('add2'),
        'cl_add_3'       => $this->request->getPost('add3'),
        'cl_state'       => $this->request->getPost('state'),
        'cl_pin_code'    => $this->request->getPost('pinCode'),
        'cl_add_city'       => $this->request->getPost('city'),
        'cl_add_district'   => $this->request->getPost('district'),
        'cl_add_country'    => $this->request->getPost('country'),
        'cl_add_registered' => $this->request->getPost('registered') ? 1 : 0,
        'cl_add_heading_of_address' => $this->request->getPost('headingAddress'),
        'cl_add_date' => $this->request->getPost('date'),
    ];

    $model = new ClAdd();

    $address = $model->find($addId);

    if ($address) {
        $clientId = $address['cm_id'];

        
        if ($data['cl_add_registered'] == 1) {
           
            $model->where('cm_id', $clientId)
                  ->where('cl_add_id !=', $addId)
                  ->set(['cl_add_registered' => 0])
                  ->update();
        }

       
        $model->update($addId, $data);

        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Address updated successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Address not found.',
        ]);
    }
}






















// UPDATE COMPLAINCE

   public function updateComp()
{
    $compId = $this->request->getPost('compId');

    $compMasterId = $this->request->getPost('compMasterId');

    $data = [
        'cl_comp_m_id'  => $compMasterId,
       
    ];

    $model = new ClComplaince();

    $compData = $model->find($compId);

    if ($compData) {
        $clientId = $compData['cm_id'];
        
        $model->update($compId, $data);

        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Complaince Updated successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Complaince not found.',
        ]);
    }
}


















// UPDATE BANK DETAILS

  public function updateBankDetails()
{
    $bankId = $this->request->getPost('bankId');

    $data = [
        'clb_bnk_h_name'       => $this->request->getPost('bankHolderName'),
        'clb_bnk_account_no'       => $this->request->getPost('bankAccount'),
        'clb_bnk_ifsc_code'       => $this->request->getPost('bankIFSC'),
        'clb_bnk_name'       => $this->request->getPost('bankName'),
        'clb_bnk_branch'    => $this->request->getPost('bankBranch'),
        'clb_bnk_type_of_ac'       => $this->request->getPost('bankTypeofAc'),
        'clb_bnk_opening_date'       => $this->request->getPost('bankOpeningDate'),
        'clb_bnk_chosing_date'    => $this->request->getPost('bankChosingDate'),
       
    ];

    $model = new ClBankDetails();

    $bank = $model->find($bankId);

    if ($bank) {
        $clientId = $bank['cm_id'];
        $model->update($bankId, $data);

        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Bank Details updated successfully.',
            'clientId' => $clientId
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Bank not found.',
        ]);
    }
}







public function setSelectedCompany()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid request type'
        ]);
    }

    $companyId = $this->request->getPost('companyId');

    if (!$companyId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Company ID is required.'
        ]);
    }

    session()->set('selected_company_id', $companyId);

     session()->remove('selected_company');

    
    $redirectUrl = '';

    switch ($companyId) {
        case 1:
        case 2:
            $redirectUrl = base_url('clientMaster'); 
            break;
        case 3:
            $redirectUrl = base_url('clientMasterLLP'); 
            break;
        case 4:
            $redirectUrl = base_url('clientMastersPartnership'); 
            break;
        case 5:
            $redirectUrl = base_url('clientMastersProperitorship'); 
            break;
        case 6:
            $redirectUrl = base_url('clientMastersTrust'); 
            break;
        default:
            $redirectUrl = base_url('clientTypeMaster'); 
    }

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Company selected successfully.',
        'redirect' => $redirectUrl
    ]);
}





public function savePartyGroup()   
{
    $request = service('request');
    $session = session();

    $mrId     = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $id          = $request->getPost('id'); 
    $category    = $request->getPost('category');
    $subCategory = $request->getPost('subCategory');

    // Ensure single values only
    if (is_array($category) || is_array($subCategory)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Only one Category and one Sub-Category are allowed.'
        ]);
    }

    if (empty($category) || empty($subCategory)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Category and Sub-Category are required.'
        ]);
    }

    $model = new PartyGroup();

    $data = [
        'pt_gr_id'     => $category,
        'pt_gr_sub_id' => $subCategory,
        'cm_id'        => $clientId,
        'mr_id'        => $mrId
    ];

    try {
        // ✅ Check if category is already assigned (ignore subcategory)
        $query = $model->where('pt_gr_id', $category)
                       ->where('cm_id', $clientId)
                       ->where('mr_id', $mrId);

        if (!empty($id)) {
            $query->where('gp_id !=', $id); // Exclude current row if updating
        }

        $existing = $query->first();

        if ($existing) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This Category is already assigned to a Sub Category.'
            ]);
        }

        // ✅ Insert or Update logic
        if (!empty($id)) {
            $model->update($id, $data);
            $message = 'Party Group updated successfully.';
        } else {
            $model->insert($data);
            $message = 'Party Group saved successfully.';
        }

        return $this->response->setJSON([
            'success'  => true,
            'message'  => $message,
            'clientId' => $clientId
        ]);
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error saving party group: ' . $e->getMessage()
        ]);
    }
}







public function showPartyGroup()
{
    $clientId = $this->request->getPost('clientId');

    if ($clientId == null) {
        
        return $this->response->setJSON([
            'success' => true,
            'client' => null,  
        ]);
    }

    if (!$clientId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Client ID not received.'
        ]);
    }

    $model = new PartyGroup();

    $db = \Config\Database::connect();

        $builder = $db->table('ekm_party_group sm');

        $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

        $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

        $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

        $builder->where('sm.cm_id', $clientId);

        $partyData = $builder->get()->getResultArray();

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Party Group',
        'data' => $partyData,
    ]);
}

public function saveCompanyByCIN()
{
    $request = $this->request->getJSON(true);
    $cin = $request['cin'];

   

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_cin_master');
    $builder->where('ekm_cin', $cin);
    $cinData = $builder->get()->getRowArray();

     

    $isRecent = $cinData && strtotime($cinData['ekm_date_update']) >= strtotime('-365 days');

    if ($isRecent) {
        $directors = $db->table('ekm_director')->where('ekm_cin', $cin)->get()->getResultArray();
        $charges = $db->table('ekm_charge')->where('ekm_cin', $cin)->get()->getResultArray();

        return $this->response->setJSON([
            'status' => 'Prefill Success',
            'message' => 'Your Data has been Successfully Fatched. You May Fill Up Remaining Information or Procced to Save',
            'data' => [
                'company_info' => $cinData,
                'directors' => $directors,
                'charges' => $charges
            ]
        ]);
    }

    // Call API
    $apiResponse = file_get_contents("https://kyc-api.surepass.io/api/v1/corporate/company-details", false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nAuthorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJmcmVzaCI6ZmFsc2UsImlhdCI6MTc0ODkzMjcwMSwianRpIjoiNDBhZjNkYjMtMjZhOS00Njg5LWFlYzItN2EzMDgwOTM2ZGJkIiwidHlwZSI6ImFjY2VzcyIsImlkZW50aXR5IjoiZGV2LnVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsIm5iZiI6MTc0ODkzMjcwMSwiZXhwIjoyMzc5NjUyNzAxLCJlbWFpbCI6InVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsInRlbmFudF9pZCI6Im1haW4iLCJ1c2VyX2NsYWltcyI6eyJzY29wZXMiOlsidXNlciJdfX0.OE6SuVISOqpCdeQAdGerfjnDB4dZ0gsFZL5MF-gSugA\r\n",
            'content' => json_encode(['id_number' => $cin])
        ]
    ]));

    $result = json_decode($apiResponse, true);



    if (!$result || !$result['success']) {
        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Invalid CIN or API error'
        ]);
    }

    $data = $result['data'];
    $companyInfo = $data['details']['company_info'];
    $directors = $data['details']['directors'] ?? [];
    $charges = $data['details']['charges'] ?? [];

    $db->transStart();

    $cinInsertData = [
        'ekm_date_update' => date('Y-m-d'),
        'ekm_comp_name' => $data['company_name'],
        'ekm_comp_type' => $data['company_type'],
        'ekm_roc_code' => $companyInfo['roc_code'],
        'ekm_reg_no' => $companyInfo['registration_number'],
        'ekm_comp_cat' => $companyInfo['company_category'],
        'ekm_comp_class' => $companyInfo['class_of_company'],
        'ekm_comp_sub_cat' => $companyInfo['company_sub_category'],
        'ekm_auth_cap' => $companyInfo['authorized_capital'],
        'ekm_paid_cap' => $companyInfo['paid_up_capital'],
        'ekm_no_of_mem' => $companyInfo['number_of_members'],
        'ekm_date_of_inc' => $companyInfo['date_of_incorporation'],
        'ekm_reg_add' => $companyInfo['registered_address'],
        'ekm_oth_add' => $companyInfo['address_other_than_ro'],
        'ekm_email' => $companyInfo['email_id'],
        'ekm_listed' => $companyInfo['listed_status'],
        'ekm_active_comp' => $companyInfo['active_compliance'],
        'ekm_stock_suspended' => $companyInfo['suspended_at_stock_exchange'],
        'ekm_last_agm' => ($companyInfo['last_agm_date'] === '1800-01-01' ? null : $companyInfo['last_agm_date']),
        'ekm_last_bs' => ($companyInfo['last_bs_date'] === '1800-01-01' ? null : $companyInfo['last_bs_date']),
        'ekm_status' => $companyInfo['company_status'],
        'ekm_status_cirp' => $companyInfo['status_under_cirp'],
        'ekm_mod_by' => 'API'
    ];

    if ($cinData) {
        $db->table('ekm_cin_master')->where('ekm_cin', $cin)->update($cinInsertData);
    } else {
        $cinInsertData['ekm_date_entry'] = date('Y-m-d');
        $cinInsertData['ekm_cin'] = $companyInfo['cin'];
        $db->table('ekm_cin_master')->insert($cinInsertData);
    }

    $db->table('ekm_director')->where('ekm_cin', $cin)->delete();
    $db->table('ekm_charge')->where('ekm_cin', $cin)->delete();
     
    foreach ($directors as $director) {
        $db->table('ekm_director')->insert([
            'ekm_date_entry' => date('Y-m-d'),
            'ekm_date_update' => date('Y-m-d'),
            'ekm_din' => $director['din_number'],
            'ekm_cin' => $companyInfo['cin'],
            'ekm_dr_name' => $director['director_name'],
            'ekm_dt_app' => $director['start_date'],
            'ekm_dt_res' => ($director['end_date'] === '1800-01-01' ? null : $director['end_date']),
            'ekm_sur_din' => $director['surrendered_din'] ?? null,
            'ekm_mod_by' => 'API'
        ]);

        /* $directorNumber = $director['din_number'];

        $this->fetchDirectorByDIN($directorNumber);*/

    }


    



    foreach ($charges as $charge) {
        $db->table('ekm_charge')->insert([
            'ekm_date_entry' => date('Y-m-d'),
            'ekm_date_update' => date('Y-m-d'),
            'ekm_cin' => $companyInfo['cin'],
            'ekm_assets_under_charge' => $charge['assets_under_charge'] ?? null,
            'ekm_charge_amount' => $charge['charge_amount'] ?? null,
            'ekm_date_of_creation' => $charge['date_of_creation'] ?? null,
            'ekm_date_of_modification' => ($charge['date_of_modification'] === '1800-01-01' ? null : $charge['date_of_modification']),
            'ekm_status' => $charge['status'] ?? null,
            'ekm_mod_by' => 'API'
        ]);

       /*  $db->table('ekm_client_charges_details')->insert([
            'date_entry' => date('Y-m-d'),
            'date_update' => date('Y-m-d'),
            'cin' => $companyInfo['cin'],
            'assets_under_charge' => $charge['assets_under_charge'] ?? null,
            'amount' => $charge['charge_amount'] ?? null,
            'date_creation' => $charge['date_of_creation'] ?? null,
            'date_satisfaction' => ($charge['date_of_modification'] === '1800-01-01' ? null : $charge['date_of_modification']),
            'status' => $charge['status'] ?? null,
            'mod_by' => 'API'
        ]);*/
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
        return $this->response->setStatusCode(500)->setJSON([
            'status' => 'error',
            'message' => 'Failed to save/update company data'
        ]);
    }

    // Get latest saved company info from DB
    $updatedCinData = $db->table('ekm_cin_master')->where('ekm_cin', $cin)->get()->getRowArray();

    return $this->response->setJSON([
        'status' => 'success',
        'message' => ($cinData ? 'Updated company, directors, and charges.' : 'Inserted company, directors, and charges.'),
        'data' => [
            'company_info' => $updatedCinData,
            'directors' => $directors,
            'charges' => $charges
        ]
    ]);
}







private function fetchDirectorByDIN($directorNumber)
{
   
   echo "DIN NO:". $directorNumber;
    

    try {
       $apiKey = "Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJmcmVzaCI6ZmFsc2UsImlhdCI6MTc0ODkzMjcwMSwianRpIjoiNDBhZjNkYjMtMjZhOS00Njg5LWFlYzItN2EzMDgwOTM2ZGJkIiwidHlwZSI6ImFjY2VzcyIsImlkZW50aXR5IjoiZGV2LnVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsIm5iZiI6MTc0ODkzMjcwMSwiZXhwIjoyMzc5NjUyNzAxLCJlbWFpbCI6InVzZXJuYW1lXzJ3aHViMXByaGlqd2NrZ2YxbndhcnU5b3J2ckBzdXJlcGFzcy5pbyIsInRlbmFudF9pZCI6Im1haW4iLCJ1c2VyX2NsYWltcyI6eyJzY29wZXMiOlsidXNlciJdfX0.OE6SuVISOqpCdeQAdGerfjnDB4dZ0gsFZL5MF-gSugA"; // Replace with actual key

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nAuthorization: $apiKey\r\n",
                'content' => json_encode(['id_number' => $directorNumber])
            ]
        ]);
        

       $response = @file_get_contents("https://kyc-api.surepass.app/api/v1/corporate/din", false, $context);
       
    
    


        if ($response === false) {
            log_message('error', "DIN API failed for $directorNumber");
            return false;
        }
 
        
        $result = json_decode($response, true);
        
         


        if (!isset($result['data'])) {
            log_message('error', "DIN API invalid format for $directorNumber");
            return false;
        }
        
 

        $db = \Config\Database::connect();

        $builder = $db->table('ekm_director');

  
       $existingDirector = $builder->where('ekm_din', $directorNumber)->get()->getRowArray();

        $directorRecord = [
        'ekm_father_name'    => null,
        'ekm_full_name'      => null,
        'ekm_dob'            =>  null,
        'ekm_nationality'    =>  null,
        'ekm_present_add'    =>  null,
        'ekm_permanent_add'  =>  null,
        'ekm_email'          =>  null,
        'ekm_pan'            =>  null,
        'ekm_comp_asso'      =>  null,
        'ekm_status'         =>  null,
        'ekm_date_update'    =>  null,
        'ekm_mod_by'         =>  'Update Check'
        ];
  

  

     if ($existingDirector) {

            echo "inside if ";  

            $builder->where('ekm_din', $directorNumber)->update($directorRecord);
        } else {

            echo "inside else "; 

            $builder->insert($directorRecord);

        }

        return true;
    } catch (\Throwable $e) {
        log_message('error', 'fetchDirectorByDIN error: ' . $e->getMessage());
        return false;
    }
}


public function compCategoryApi()
{
   
   $request = $this->request->getJSON(true);

    $classOfcomp      = $request['classOfcomp'];
    $compCategory     = $request['compCategory'];
    $compSubCategory  = $request['compSubCategory'];

    $classOfCompanyModel   = new ClassOfCompany();
    $compCategoryModel     = new CategoryOfCompany();
    $subCompCategoryModel  = new SubCategoryOfCompany();

    
    $classOfCompanyApi  = $classOfCompanyModel->like('coc_name', $classOfcomp)->first();
    $compCategoryApi    = $compCategoryModel->like('cc_name', $compCategory)->first();
    $compSubCategoryApi = $subCompCategoryModel->like('scc_name', $compSubCategory)->first();
    
   
    return $this->response->setJSON([
        'status'  => 'existing',
        'message' => 'Company category details found.',
        'data'    => [
            'class'    => $classOfCompanyApi,
            'category' => $compCategoryApi,
            'sub_cat'  => $compSubCategoryApi
        ]
    ]);
}








public function getLocationByPin()    
{
    try {
        $pin = trim(preg_replace('/\D/', '', $this->request->getPost('pin_code')));

        if (!preg_match('/^\d{6}$/', $pin)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid PIN format'
            ]);
        }

        $db = \Config\Database::connect();

        $builder = $db->table('india_pincodes');

        $row = $builder->where('pincode', $pin)->get()->getRow();

        if ($row) {
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'country'  => $row->country ?? '',
                    'state'    => $row->state ?? '',
                    'district' => $row->district ?? '',
                   
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No record found for this PIN'
            ]);
        }

    } catch (\Throwable $e) {
        log_message('error', 'PIN Lookup Error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'An unexpected error occurred. Please try again.'
        ]);
    }
}



public function getDistrictsByState()
{
    $state = $this->request->getPost('state_name');

     $db = \Config\Database::connect();
    $builder = $db->table('india_pincodes');
    $builder->select('DISTINCT(district)');
    $builder->where('state', $state);
    $builder->orderBy('district', 'ASC');
    $query = $builder->get()->getResultArray();

    $districts = array_column($query, 'district');

    return $this->response->setJSON(['data' => $districts]);
}



public function deleteClientData()
{
    try {
        $clientId = $this->request->getPost('clientId');
        $password = $this->request->getPost('password');

        if (empty($password)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Password is required.',
            ]);
        }

        $session = session();
        $mrId  = $session->get('usr_mr_id');

       

        $userModel = new UsrLogin();
        $user = $userModel->where('usr_mr_id',$mrId)->first();


        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

     
        if (password_verify($password, $user['usr_pass'])) {
            
        } elseif (md5($password) === $user['usr_pass']) {
            
            $userModel->update($userId, ['usr_pass' => password_hash($password, PASSWORD_DEFAULT)]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid password. Deletion not allowed.',
            ]);
        }

        $clientModel = new \App\Models\ClientMaster();
        $clientData = $clientModel->find($clientId);

        if (!$clientData) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Client details not found.',
            ]);
        }

        if (!$clientModel->delete($clientId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete client.',
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Client and related data deleted successfully.',
        ]);
    } catch (\Throwable $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Something went wrong: ' . $e->getMessage(),
        ]);
    }
}


public function checkRegisteredAddress() 
{
    $clientId = $this->request->getPost('client_id');
    $clAddModel = new ClAdd();

    $dataAddress = $clAddModel->where('cm_id', $clientId)
                              ->where('cl_add_registered', 1)
                              ->first(); // get a single row
    /*echo "<pre>";

    print_r($dataAddress);

    echo "</pre>";
    
    exit();
*/

    if ($dataAddress) {
        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'date_of_creation'     => $dataAddress['cl_add_date'] ?? '',
                'heading_of_address'   => $dataAddress['cl_add_heading_of_address'] ?? '',
                'address1'             => $dataAddress['cl_add_1'] ?? '',
                'address2'             => $dataAddress['cl_add_2'] ?? '',
                'pin_code'             => $dataAddress['cl_pin_code'] ?? '',
                'country'              => $dataAddress['cl_add_country'] ?? 'India',
                'state_id'             => $dataAddress['cl_state'] ?? '',
                'district_id'          => $dataAddress['cl_add_district'] ?? '',
                'city'                 => $dataAddress['cl_add_city'] ?? '',
            ]
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'not_found'
        ]);
    }
}
















}
