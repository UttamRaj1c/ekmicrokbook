<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ComplianceCreations;
use App\Models\ComplianceMaster;

class ComplianceCreation extends BaseController
{
    public function index()
    {
        //
    }

    public function complianceCreation()
{
    $db = \Config\Database::connect();

    $builder = $db->table('ekm_compliance_creations cc');
    $builder->select('cc.*, cm.cl_comp_name');
    $builder->join('ekm_compliance_master cm', 'cm.cl_comp_m_id = cc.cl_comp_m_id', 'left');

    $data = $builder->get()->getResultArray();

    $compMasterModel = new ComplianceMaster();
    $compData = $compMasterModel->findAll();

    return view('ComplianceCreation/complianceCreate', [
        'data' => $data,
        'compData' => $compData
    ]);
}

    public function addComplianceCreation()
{
     $session = session();

    $mrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');


    $data = [
        'cc_comp_name'     => $this->request->getPost('name'),
        'cc_filling_day'   => $this->request->getPost('day'),
        'cc_filling_month' => $this->request->getPost('month'),
        'cl_comp_m_id'      => $this->request->getPost('category'),
        'cm_id'            => $clientId,
        'mr_id'            => $mrId
    ];

    
    if (empty($data['cc_comp_name']) || empty($data['cc_filling_day']) || empty($data['cc_filling_month']) || empty($data['cl_comp_m_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'All fields are required.',
        ]);
    }

    $model = new ComplianceCreations();

    if ($model->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Compliance Creation created successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create compliance.',
            'errors'  => $model->errors(), 
        ]);
    }
}

public function complianceCreationEdit($id)
{
    $db = \Config\Database::connect();
    $builder = $db->table('ekm_compliance_creations cc');
    $builder->select('cc.*, cm.cl_comp_name');
    $builder->join('ekm_compliance_master cm', 'cm.cl_comp_m_id = cc.cl_comp_m_id', 'left');
    $builder->where('cc.cc_comp_id', $id); 
    $complianceCreationData = $builder->get()->getRowArray(); 
    $compMasterModel = new ComplianceMaster();
    $compData = $compMasterModel->findAll();

    return view('ComplianceCreation/complianceEdit', [
        'data' => $complianceCreationData,
        'compData' => $compData
    ]);
}




  public function updateComplianceCreation()
{
    $compId = $this->request->getPost('compId');

    $data = [
        'cc_comp_name'     => $this->request->getPost('name'),
        'cc_filling_day'   => $this->request->getPost('day'),
        'cc_filling_month' => $this->request->getPost('month'),
        'cl_comp_m_id'      => $this->request->getPost('category'),
    ];

    
    if (empty($data['cc_comp_name']) || empty($data['cc_filling_day']) || empty($data['cc_filling_month']) || empty($data['cl_comp_m_id'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'All fields are required.',
        ]);
    }

    $model = new ComplianceCreations();

    if ($model->update($compId,$data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Compliance Creation updated Successfully.',
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update compliance.',
            'errors'  => $model->errors(), 
        ]);
    }
}




public function complianceCreationDetete()
{
    $id = $this->request->getPost('compId');


    $model = new ComplianceCreations(); 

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


public function complianceCalendar()
{
    $session = session();

    $mrId = $session->get('usr_mr_id');

    $clientId = $session->get('selected_client_id');

    $model = new ComplianceCreations(); 
     
    $data = $model->where('cm_id',$clientId)->findAll();
    
    return view('ComplianceCreation/complianceView',['data' => $data]);
}




}
