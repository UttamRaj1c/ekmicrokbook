<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ComplianceMaster;
use App\Models\ComplianceSetupModel;

class ComplianceSetupMaster extends BaseController
{
    public function index()
    {
        //
    }



    public function complianceSetup()
{
    $compMasterModel = new ComplianceMaster();
    $compliancModel = new ComplianceSetupModel();

    $compData = $compMasterModel->findAll();

    $complianceData = $compliancModel
        ->select('ekm_compliance_set_master.*, ekm_compliance_master.cl_comp_name')
        ->join('ekm_compliance_master', 'ekm_compliance_master.cl_comp_m_id = ekm_compliance_set_master.pt_gr_id', 'left')
        ->findAll();


    return view('ComplianceSetupMaster/complianceSetup', [
        'compData' => $compData,
        'complianceData' => $complianceData
    ]);
}



  public function saveComplianceSetup()
{
    
     $session = session();

    $mrId = $session->get('usr_mr_id');

    if ($this->request->isAJAX()) {
        $data = [
            'csm_m_name' => $this->request->getPost('csm_m_name'),
            'csm_m_r_f_filling' => $this->request->getPost('csm_m_r_f_filling'),
            'csm_m_purpose' => $this->request->getPost('csm_m_purpose'),
            'csm_m_timeline' => $this->request->getPost('csm_m_timeline'),
            'pt_gr_id' => $this->request->getPost('pt_gr_id'),
            'csm_m_private_limited' => $this->request->getPost('csm_m_private_limited'),
            'csm_m_public_limited' => $this->request->getPost('csm_m_public_limited'),
            'csm_m_opc' => $this->request->getPost('csm_m_opc'),
            'csm_m_small_compnay' => $this->request->getPost('csm_m_small_compnay'),
            'csm_m_listed' => $this->request->getPost('csm_m_listed'),
            'csm_m_nidhi' => $this->request->getPost('csm_m_nidhi'),
            'csm_m_nbfc' => $this->request->getPost('csm_m_nbfc'),
            'csm_m_llp' => $this->request->getPost('csm_m_llp'),
            'mr_id'    => $mrId
        ];
   

        $model = new ComplianceSetupModel();
        
        $model->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Compliance saved successfully.'
        ]);
    }

    return $this->response->setJSON([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
}




public function deleteComplianceSetup()
{
    $id = $this->request->getPost('compId');

    $model = new ComplianceSetupModel(); 

    if ($id) {
        $deleted = $model->delete($id);

        if ($deleted) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Deleted successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Delete failed.',
            ]);
        }
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'ID not provided.',
        ]);
    }
}



public function editComplianceSetup($id)
{

 $compMasterModel = new ComplianceMaster();

    $compliancModel = new ComplianceSetupModel();

    $compData = $compMasterModel->findAll();

    $complianceData = $compliancModel->find($id);

        return view('ComplianceSetupMaster/complianceSetupEdit',
            [
                'compData' => $compData,
                'complianceData' => $complianceData
            ]
        );
   
}


 public function updateComplianceSetup()
{
    $session = session();
    $mrId = $session->get('usr_mr_id');
    $id = $this->request->getPost('csm_m_id');

    if ($this->request->isAJAX()) {
        $data = [
            'csm_m_name'             => $this->request->getPost('csm_m_name'),
            'csm_m_r_f_filling'      => $this->request->getPost('csm_m_r_f_filling'),
            'csm_m_purpose'          => $this->request->getPost('csm_m_purpose'),
            'csm_m_timeline'         => $this->request->getPost('csm_m_timeline'),
            'pt_gr_id'               => $this->request->getPost('pt_gr_id'),
            'csm_m_private_limited'  => $this->request->getPost('csm_m_private_limited') ?? 0,
            'csm_m_public_limited'   => $this->request->getPost('csm_m_public_limited') ?? 0,
            'csm_m_opc'              => $this->request->getPost('csm_m_opc') ?? 0,
            'csm_m_small_compnay'    => $this->request->getPost('csm_m_small_compnay') ?? 0,
            'csm_m_listed'           => $this->request->getPost('csm_m_listed') ?? 0,
            'csm_m_nidhi'            => $this->request->getPost('csm_m_nidhi') ?? 0,
            'csm_m_nbfc'             => $this->request->getPost('csm_m_nbfc') ?? 0,
            'csm_m_llp'              => $this->request->getPost('csm_m_llp') ?? 0,
            'mr_id'                  => $mrId
        ];

        $model = new \App\Models\ComplianceSetupModel();

        if ($model->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Compliance updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Update failed. Please try again.'
            ]);
        }
    }

    return $this->response->setJSON([
        'success' => false,
        'message' => 'Invalid request.'
    ]);
}






}
