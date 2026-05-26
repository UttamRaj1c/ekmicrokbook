<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ClientMaster;

class SuppliersController extends BaseController
{
    public function index()
    {
        //
    }



    public function suppliersAdd(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

        return view('Suppliers/suppliersAdd',[

            'clientData' => $clientData
        ]);
    }

    public function suppliersAdd2(){

        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientModel = new ClientMaster();

        $clientData = $clientModel->where('mr_id',$usrMrId)->findAll();

        return view('Suppliers/suppliersAdd2',[

            'clientData' => $clientData
        ]);
    }


   public function suppliersSave()
{
    helper(['form']);
    $request = service('request');

    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');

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
        'created_at'        => date('Y-m-d'),
        'updated_at'        => date('Y-m-d')
    ];

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_suppliers_master');

    if ($builder->insert($data)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Supplier saved successfully!',
            'smId'    => $db->insertID()
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save supplier.'
        ]);
    }
}

public function suppliersSearch(){

        return view('Suppliers/suppliersSearch');
    }




  public function suppliersSearchDetails()
{
    $input = $this->request->getJSON(true);

    $pan     = $input['pan'] ?? null;
    $name    = $input['name'] ?? null;
    $contact = $input['contact'] ?? null;

    $nameFilterType        = $input['name_filter_type'] ?? 'anywhere'; 
    $nameFilterTypePan     = $input['name_filter_type_pan'] ?? 'anywhere';
    $nameFilterTypeContact = $input['name_filter_type_contact'] ?? 'anywhere';

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_suppliers_master');

    // PAN filter
    if (!empty($pan)) {
        switch ($nameFilterTypePan) {
            case 'exact':
                $builder->where('sm_pan', $pan);
                break;
            case 'start':
                $builder->like('sm_pan', $pan, 'after'); // pan%
                break;
            case 'end':
                $builder->like('sm_pan', $pan, 'before'); // %pan
                break;
            case 'anywhere':
            default:
                $builder->like('sm_pan', $pan); // %pan%
                break;
        }
    }

    // Firm name filter
    if (!empty($name)) {
        switch ($nameFilterType) {
            case 'exact':
                $builder->where('sm_firm_name', $name);
                break;
            case 'start':
                $builder->like('sm_firm_name', $name, 'after');
                break;
            case 'end':
                $builder->like('sm_firm_name', $name, 'before');
                break;
            case 'anywhere':
            default:
                $builder->like('sm_firm_name', $name);
                break;
        }
    }

    // Mobile contact filter
    if (!empty($contact)) {
        switch ($nameFilterTypeContact) {
            case 'exact':
                $builder->where('sm_mobile_no', $contact);
                break;
            case 'start':
                $builder->like('sm_mobile_no', $contact, 'after');
                break;
            case 'end':
                $builder->like('sm_mobile_no', $contact, 'before');
                break;
            case 'anywhere':
            default:
                $builder->like('sm_mobile_no', $contact);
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

 public function suppliersEditDetails($id)
{
    $db = \Config\Database::connect();
    $builder = $db->table('ekm_suppliers_master');

    if (!$id || !is_numeric($id)) {
        return redirect()->to('/suppliersSearch')->with('error', 'Invalid supplier ID.');
    }

    $supplier = $builder->where('sm_id', $id)->get()->getRowArray();

    if (!$supplier) {
        return redirect()->to('/suppliersSearch')->with('error', 'Supplier not found.');
    }

    return view('suppliers/suppliersEdit', [
        'supplier' => $supplier
    ]);
}


public function suppliersEditDetails2($id)
{
    $db = \Config\Database::connect();
    $builder = $db->table('ekm_suppliers_master');

    if (!$id || !is_numeric($id)) {
        return redirect()->to('/suppliersSearch')->with('error', 'Invalid supplier ID.');
    }

    $supplier = $builder->where('sm_id', $id)->get()->getRowArray();

    if (!$supplier) {
        return redirect()->to('/suppliersSearch')->with('error', 'Supplier not found.');
    }

    return view('suppliers/suppliersEdit2', [
        'supplier' => $supplier
    ]);
}



public function suppliersUpdate()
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
