<?php

namespace App\Controllers;
use App\Models\ClientMaster;
use App\Models\PartyGroup;
use App\Models\ClientTypeMaster;
use App\Models\ClientSeqmentMaster;
use App\Models\ClComplaince;
use App\Models\ClAdd;
use App\Models\ComplianceMaster;
use App\Models\ClBankDetails;
use App\Models\ClassOfCompany;
use App\Models\CategoryOfCompany;
use App\Models\SubCategoryOfCompany;
use App\Models\TypeOfIndustry;
use App\Models\PartyGroupMaster;

class Home extends BaseController
{
  

  public function index(): string
{
    $session = session(); 
    
    if (!$session->has('logged_in') || !$session->get('logged_in')) {
        return redirect()->to(base_url('/sign-in'))->with('error', 'Please log in first.');
    } 

        $mr_id = $session->get('usr_mr_id');

        $companyType = $session->get('selected_company');

        $clientModel = new ClientMaster();

        $clientTypeModel =  new ClientTypeMaster();

        $partyGroupModel = new PartyGroup();

        $clientSeqmentModel = new ClientSeqmentMaster();

        $compMasterModel = new ComplianceMaster();

        $complianceModel = new ClComplaince();

        $classOfCompanyModel  =  new ClassOfCompany();

        $categoryOfCompanyModel = new CategoryOfCompany();

        $subCategoryOfCompanyModel = new SubCategoryOfCompany();

        $typeOfIndustryModel = new TypeOfIndustry();

        $classOfCompanyData  =  $classOfCompanyModel->findAll();

        $categoryOfCompanyData = $categoryOfCompanyModel->findAll();

        $subCategoryOfCompanyData = $subCategoryOfCompanyModel->findAll();

        $typeOfIndustryData = $typeOfIndustryModel->findAll();

        $clientData = $clientModel->where('mr_id',$mr_id)->findAll();

        $clientId = $session->get('selected_client_id');

        $clientList = $clientModel->where('mr_id', $mr_id)
                ->orderBy('cm_id', 'DESC') 
                ->limit(10)
                ->findAll();

        $partyGroupingModel = new PartyGroupMaster();

        $groupCateData = $partyGroupingModel->findAll();

       

        $db = \Config\Database::connect();

        $builder = $db->table('ekm_party_group sm');

        $builder->select('sm.*, gm.pt_gr_cate_name,pm.pt_gr_sub_name');

        $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

        $builder->join('ekm_party_group_sub_master pm', 'pm.pt_gr_sub_id = sm.pt_gr_sub_id');

        $builder->where('sm.cm_id', $clientId);

        $partyGroupData = $builder->get()->getResultArray();

         

        $clientTypeData  = $clientTypeModel->findAll();

        $clientSeqmentData = $clientSeqmentModel->findAll();

        $compData = $compMasterModel->findAll();

        $selectedCompliance = $complianceModel->where('cm_id', $clientId)->findAll();

        $selectedComplianceIds = array_column($selectedCompliance, 'cl_comp_m_id');

        return view('ClientMaster/clientMaster',
            [
            'clientTypeData' => $clientTypeData,

            'clientSeqmentData'=> $clientSeqmentData,

            'compData' => $compData,

            'clientData' => $clientData,
            
            'selectedComplianceIds' => $selectedComplianceIds,

            'classOfCompanyData' => $classOfCompanyData,

            'categoryOfCompanyData' => $categoryOfCompanyData,

            'subCategoryOfCompanyData' => $subCategoryOfCompanyData,
            
            'typeOfIndustryData' => $typeOfIndustryData,

            'clientList'        => $clientList,

            'groupCateData'          => $groupCateData,

            'partyGroupData'         => $partyGroupData
           
        ]);
}


}
