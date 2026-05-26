<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\LeadStatus;
use App\Models\LeadsMaster;

class LeadsManagementController extends BaseController
{
    public function index()
    {
        //
    }

    /*public function leadsManagementLists(){

      $session = session(); 

      $mr_id = $session->get('usr_mr_id');

      $leadModel = new LeadsMaster();

      $model = new LeadStatus();

      $data = $model->findAll();

      $leadData = $leadModel->select('ekm_leads_master.*, leads_status.st_name AS lead_status_name, leads_status.st_label_color AS color_name')->join('leads_status', 'leads_status.st_id = ekm_leads_master.led_st_id', 'left')->where('ekm_leads_master.mr_id', $mr_id)->findAll();

 
        return view('LeadsManagement/leadsManagementList',
            [
                'leadData' => $leadData,
                'data' => $data
            ]);
    }*/

    public function leadsManagementLists()
{
    $session = session(); 
    $mr_id = $session->get('usr_mr_id');

    $leadModel = new LeadsMaster();
    $model = new LeadStatus();
    $statusData = $model->findAll();

    // Get POST filter data
    $filters = $this->request->getPost();



    $leadModel->select('ekm_leads_master.*, leads_status.st_name AS lead_status_name, leads_status.st_label_color AS color_name')
              ->join('leads_status', 'leads_status.st_id = ekm_leads_master.led_st_id', 'left')
              ->where('ekm_leads_master.mr_id', $mr_id);

    // Apply filters conditionally
    if (!empty($filters['filterSdate']) && !empty($filters['filterEdate'])) {
        $leadModel->where('ekm_leads_master.created_at >=', $filters['filterSdate'])
                  ->where('ekm_leads_master.created_at <=', $filters['filterEdate']);
    }

    if (!empty($filters['filterContactName'])) {
        $leadModel->like('ekm_leads_master.led_contact_name', $filters['filterContactName']);
    }
    if (!empty($filters['filterCompanyName'])) {
        $leadModel->like('ekm_leads_master.led_company_name', $filters['filterCompanyName']);
    }
    if (!empty($filters['filterContactNo'])) {
        $leadModel->where('ekm_leads_master.led_contact_no', $filters['filterContactNo']);
    }
    if (!empty($filters['filterEmail'])) {
        $leadModel->where('ekm_leads_master.led_email', $filters['filterEmail']);
    }
    if (!empty($filters['filterLeadStatus'])) {
        $leadModel->where('ekm_leads_master.led_st_id', $filters['filterLeadStatus']);
    }

    $leadData = $leadModel->findAll();

    if ($this->request->isAJAX()) {
        return $this->response->setJSON([
            'success' => true,
            'leadData' => $leadData,
        ]);
    }

    return view('LeadsManagement/leadsManagementList', [
        'leadData' => $leadData,
        'data' => $statusData
    ]);
}

    public function leadsManagementAdds(){

        $model = new LeadStatus();

        $data = $model->findAll();

        return view('LeadsManagement/leadsManagementAdd',
            [
                'data' => $data
            ]);
    }


    public function leadsSave(){

      $leadModel = new LeadsMaster();

      $session = session(); 

      $mr_id = $session->get('usr_mr_id');

        $data = [
            'led_contact_name' => $this->request->getPost('contact_name'),
            'led_company_name' => $this->request->getPost('company_name'),
            'led_contact_no'   => $this->request->getPost('contact_no'),
            'led_email'        => $this->request->getPost('email'),
            'led_next_follow_up'    => $this->request->getPost('follow_up'),
            'led_feedback'     => $this->request->getPost('feedback'),
            'led_st_id'  => $this->request->getPost('lead_status'),
            'mr_id' => $mr_id
        ];


        if ($leadModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Lead saved successfully!'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save lead.',
                'errors'  => $leadModel->errors()
            ]);
        }

    }
    

    public function leadsEdit($id) {

       $leadModel = new LeadsMaster();

       $model = new LeadStatus();

       $leadData = $leadModel->find($id);

       $data = $model->findAll();

        if (!$leadData) {
            session()->setFlashdata('error', 'Leads not found.');
            return redirect()->to(base_url('/leadsManagementList'));
        }

        return view('LeadsManagement/leadsManagementEdit',[
            'leadData' => $leadData,
            'data' => $data
        ]);
    }

public function leadsUpdate(){

      $leadModel = new LeadsMaster();

      $leadId = $this->request->getPost('leadId');

        $data = [
            'led_contact_name' => $this->request->getPost('contact_name'),
            'led_company_name' => $this->request->getPost('company_name'),
            'led_contact_no'   => $this->request->getPost('contact_no'),
            'led_email'        => $this->request->getPost('email'),
            'led_next_follow_up'    => $this->request->getPost('follow_up'),
            'led_feedback'     => $this->request->getPost('feedback'),
            'led_st_id'  => $this->request->getPost('lead_status'),
        ];


        if ($leadModel->find($leadId)) {
            $leadModel->update($leadId,$data);

           session()->setFlashdata('success', 'Leads deleted successfully.');
           return redirect()->to(base_url('/leadsManagementList'));
        } else {
           session()->setFlashdata('error', 'Leads deleted Failed.');
           return redirect()->to(base_url('/leadsManagementList'));
        }

    }


     public function leadsDelete($id)
    {
        $leadModel = new LeadsMaster();

         $leadModel->delete($id);

        session()->setFlashdata('success', 'Leads deleted successfully.');

        return redirect()->to(base_url('/leadsManagementList'));
    }
   

}
