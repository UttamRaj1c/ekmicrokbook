<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;

class EmployeeController extends BaseController
{
    public function index()
    {
        //
    }


    public function employeesAdd(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

        return view('Employees/employeeAdd',
            [
                'clientData'  => $clientData
            ]);
    }


   public function employeesSave()
{
    helper(['form']);
    $request = service('request');

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

   $data = [
    'emp_name'                => $request->getPost('emp_name'),
    'emp_nick_name'          => $request->getPost('emp_nick_name'),
    'emp_pan'                => $request->getPost('emp_pan'),
    'emp_aadhar'             => $request->getPost('emp_aadhar'),
    'emp_dob'                => $request->getPost('emp_dob'),
    'emp_gender'             => $request->getPost('emp_gender'),
    'emp_father'             => $request->getPost('emp_father'),
    'emp_spouse'             => $request->getPost('emp_spouse'),
    'emp_qualification'      => $request->getPost('emp_qualification'),
    'emp_computer_literacy'  => $request->getPost('emp_computer_literacy'),
    'emp_address'            => $request->getPost('emp_address'),
    'emp_marital_status'     => $request->getPost('emp_marital_status'),
    'emp_marriage_date'      => $request->getPost('emp_marriage_date'),
    'emp_hobbies'            => $request->getPost('emp_hobbies'),
    'emp_special_talent'     => $request->getPost('emp_special_talent'),
    'emp_blood_group_self'   => $request->getPost('emp_blood_group_self'),
    'emp_blood_donor'        => $request->getPost('emp_blood_donor'),
    'emp_blood_group_spouse' => $request->getPost('emp_blood_group_spouse'),
    'emp_nominee_terminal'   => $request->getPost('emp_nominee_terminal'),
    'emp_languages'          => $request->getPost('emp_languages'),
    'emp_social_activity'    => $request->getPost('emp_social_activity'),
    'emp_handicapped'        => $request->getPost('emp_handicapped'),
    'emp_handicap_detail'    => $request->getPost('emp_handicap_detail'),
    'emp_ex_serviceman'      => $request->getPost('emp_ex_serviceman'),
    'emp_ex_serviceman_detail'=> $request->getPost('emp_ex_serviceman_detail'),
    'emp_prev_experience'    => $request->getPost('emp_prev_experience'),
    'emp_works_handled'      => $request->getPost('emp_works_handled'),
    'cm_id'                  => $clientId,
    'mr_id'                  => $usrMrId,
    'created_at'             => date('Y-m-d'),
    'updated_at'             => date('Y-m-d')
];


   $db = \Config\Database::connect();
$builder = $db->table('ekm_employee_master');

if ($builder->insert($data)) {
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Employee saved successfully!',
        'empId'   => $db->insertID()
    ]);
} else {
    return $this->response->setJSON([
        'success' => false,
        'message' => 'Failed to save employee.'
    ]);
}
}

public function employeesSearch(){

        return view('Employees/employeeSearch');
    }




  public function employeesSearchDetails()
{
    $input = $this->request->getJSON(true);

    $pan     = $input['pan'] ?? null;
    $name    = $input['name'] ?? null;
    $contact = $input['contact'] ?? null;

    $nameFilterType        = $input['name_filter_type'] ?? 'anywhere'; 
    $nameFilterTypePan     = $input['name_filter_type_pan'] ?? 'anywhere';
    $nameFilterTypeContact = $input['name_filter_type_contact'] ?? 'anywhere';

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_employee_master');

    // PAN filter
    if (!empty($pan)) {
        switch ($nameFilterTypePan) {
            case 'exact':
                $builder->where('emp_pan', $pan);
                break;
            case 'start':
                $builder->like('emp_pan', $pan, 'after'); // pan%
                break;
            case 'end':
                $builder->like('emp_pan', $pan, 'before'); // %pan
                break;
            case 'anywhere':
            default:
                $builder->like('emp_pan', $pan); // %pan%
                break;
        }
    }

    // Firm name filter
    if (!empty($name)) {
        switch ($nameFilterType) {
            case 'exact':
                $builder->where('emp_name', $name);
                break;
            case 'start':
                $builder->like('emp_name', $name, 'after');
                break;
            case 'end':
                $builder->like('emp_name', $name, 'before');
                break;
            case 'anywhere':
            default:
                $builder->like('emp_name', $name);
                break;
        }
    }

   

    // Fetch results
    $data = $builder->get()->getResultArray();

    if (!empty($data)) {
        return $this->response->setJSON([
            'success' => true,
            'status'  => 'existing',
            'message' => 'Supplier(s) found.',
            'data'    => $data
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'status'  => 'new',
            'message' => 'No matching suppliers found.'
        ]);
    }
}

 public function employeesEditDetails($id)
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $clientModel = new ClientMaster();

    $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_employee_master');

    if (!$id || !is_numeric($id)) {
        return redirect()->to('/employeeSearch')->with('error', 'Invalid Employees ID.');
    }

    $employee = $builder->where('emp_id', $id)->get()->getRowArray();

    if (!$employee) {
        return redirect()->to('/employeeSearch')->with('error', 'Employees not found.');
    }

    return view('Employees/employeeEdit', [
        'employee' => $employee,
        'clientData' => $clientData
    ]);
}



public function employeesUpdate()
{
    helper(['form']);
    $request = service('request');

    $session  = session();
    $usrMrId  = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

    $id = $request->getPost('sm_id');

    $data = [
        'sm_firm_name'      => $request->getPost('sm_firm_name'),
        'sm_nick_name'      => $request->getPost('sm_nick_name'),
        'sm_cons'           => $request->getPost('sm_cons'),
        'sm_pan'            => $request->getPost('sm_pan'),
        'sm_tan'            => $request->getPost('sm_tan'),
        'sm_mobile_no'      => $request->getPost('sm_mobile_no'),
        'sm_mail'           => $request->getPost('sm_mail'),
        'sm_address'        => $request->getPost('sm_address'),
        'sm_gstin'          => $request->getPost('sm_gstin'),
        'sm_iec_code'       => $request->getPost('sm_iec_code'),
        'sm_country'        => $request->getPost('sm_country'),
        'sm_sez'            => $request->getPost('sm_sez'),
        'sm_rcm_app'        => $request->getPost('sm_rcm_app'),
        'sm_contact_name'   => $request->getPost('sm_contact_name'),
        'sm_contact_mail'   => $request->getPost('sm_contact_mail'),
        'sm_credit_period'  => $request->getPost('sm_credit_period'),
        'sm_remark'         => $request->getPost('sm_remarks'),
        'cm_id'             => $clientId,
        'mr_id'             => $usrMrId,
        'updated_at'        => date('Y-m-d')
    ];

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_suppliers_master');

    $builder->where('sm_id', $id);
    $updated = $builder->update($data);

    if ($updated) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Supplier updated successfully!',
            'smId'    => $id
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update supplier.'
        ]);
    }
}











}
