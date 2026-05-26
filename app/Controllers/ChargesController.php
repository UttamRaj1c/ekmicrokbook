<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Controllers\BaseController;
use App\Models\ClientMaster;
use App\Models\ClientChargesModel;

class ChargesController extends BaseController
{
    protected $clientModel;
    protected $chargesModel;
   
    public function __construct()
    {
        $this->clientModel = new ClientMaster();
        $this->chargesModel = new ClientChargesModel();
    }

    public function chargesList()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $clientId = $session->get('selected_client_id');

        $clientData = $this->clientModel->getClientsByMrId($usrMrId);
        $chargesData = $this->chargesModel->getChargesByClientId($clientId);

        return view('chargesMaster/chargesList', [
            'clientData' => $clientData,
            'chargesData' => $chargesData
        ]);
    }

    public function chargesSave()
{
    $session = session();
    $clientId = $session->get('selected_client_id');
    
    $validation = \Config\Services::validation();
    
    // Single setRules call with all rules and messages
    $validation->setRules([
        'last_action' => [
            'label' => 'Last Action',
            'rules' => 'required|in_list[Satisfaction,Creation,Modification]',
            'errors' => [
                'required' => 'Please select a last action',
                'in_list' => 'Invalid action selected'
            ]
        ],
        'bank' => [
            'label' => 'Bank',
            'rules' => 'required|max_length[100]',
            'errors' => [
                'required' => 'Bank name is required',
                'max_length' => 'Bank name too long (max 100 chars)'
            ]
        ],
        'amount' => [
            'label' => 'Amount',
            'rules' => 'permit_empty|decimal',
            'errors' => [
                'decimal' => 'Amount must be a valid number'
            ]
        ],
        'dt_creation' => [
            'label' => 'Creation Date',
            'rules' => 'required|valid_date',
            'errors' => [
                'required' => 'Date is required',
                'valid_date' => 'Invalid creation date (YYYY-MM-DD)'
            ]
        ],
        'dt_satisfaction' => [
            'label' => 'Satisfaction Date',
            'rules' => 'required|valid_date',
            'errors' => [
                'required' => 'Satisfaction date is required',
                'valid_date' => 'Invalid satisfaction date (YYYY-MM-DD)'
            ]
        ],
        'security' => [
            'label' => 'Security',
            'rules' => 'permit_empty|max_length[255]',
            'errors' => [
                'max_length' => 'Security info too long'
            ]
        ],
        'comments' => [
            'label' => 'Comments',
            'rules' => 'permit_empty|max_length[500]',
            'errors' => [
                'max_length' => 'Comments too long'
            ]
        ],
         'charge_id' => [
            'label' => 'Charge Id',
            'rules' => 'permit_empty|max_length[225]',
            'errors' => [
                'max_length' => 'Charge  too long'
            ]
        ],
         'status' => [
            'label' => 'Current Status',
            'rules' => 'permit_empty|max_length[500]',
            'errors' => [
                'max_length' => 'Current Status too long'
            ]
        ]
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $validation->getErrors()
        ]);
    }

    try {
         $session = session();

        $data = [
            'mr_id' => $session->get('usr_mr_id'),
            'cm_id' => esc($this->request->getPost('client_nick_id')),
            'last_action' => esc($this->request->getPost('last_action')),
            'bank' => esc($this->request->getPost('bank')),
            'amount' => $this->request->getPost('amount') ? (float)$this->request->getPost('amount') : null,
            'date_creation' => $this->request->getPost('dt_creation'), // Map dt_ to date_
            'date_satisfaction' => $this->request->getPost('dt_satisfaction'),
            'security' => esc($this->request->getPost('security')),
            'comments' => esc($this->request->getPost('comments')),
            'mr_id' => $session->get('usr_mr_id'), // Added missing mr_id
            'chrg_id' => esc($this->request->getPost('charge_id')),
            'status' => esc($this->request->getPost('current_status')),
        ];

        $saved = $this->chargesModel->save($data);
        
        if (!$saved) {
            throw new \RuntimeException('Failed to save to database: ' . $this->chargesModel->errors());
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Charge details saved successfully',
            'insert_id' => $this->chargesModel->getInsertID()
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Charges save error: ' . $e->getMessage());
        return $this->response->setJSON([
            'status' => 'error',
            'message' => $e->getMessage() // Return actual error message
        ]);
    }
}


public function deleteCharges()
{
    // Debug logging
    log_message('debug', 'Delete request received. POST data: ' . print_r($this->request->getPost(), true));
    
    // Verify request is AJAX
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid request type'
        ])->setStatusCode(400);
    }

    $id = $this->request->getPost('id');
    
    // Validate ID exists and is numeric
    if (empty($id) || !is_numeric($id)) {
        log_message('error', 'Invalid ID provided: ' . $id);
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Valid ID not provided'
        ])->setStatusCode(400);
    }

    try {
        $deleted = $this->chargesModel->delete($id);
        
        if ($deleted) {
            log_message('info', 'Record deleted successfully. ID: ' . $id);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Record deleted successfully'
            ]);
        }
        
        log_message('warning', 'Delete failed - record not found. ID: ' . $id);
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Record not found or already deleted'
        ]);
        
    } catch (\Exception $e) {
        log_message('error', 'Delete error: ' . $e->getMessage());
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Database error occurred'
        ])->setStatusCode(500);
    }
}





}