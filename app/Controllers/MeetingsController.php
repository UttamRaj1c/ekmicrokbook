<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientMaster;

use App\Models\WorkshopMinutesShortCodeModel;
use App\Models\WorkshopMinutesZoneModel;
use App\Models\WorkshopMinutesZoneHeadingModel;
use App\Models\WorkshopMinutesZoneDetailsModel;
use App\Models\WorkshopMinutesZonePresenceModel;
use App\Models\WorkshopMinutesZoneChairpersonModel;
use App\Models\WorkshopMinutesZoneQuorumModel;
use App\Models\WorkshopMinutesZoneReadingNoticeModel;
use App\Models\WorkshopMinutesZoneInitiateBusinessModel;
use App\Models\WorkshopMinutesZoneResolutionsModel;
use App\Models\WorkshopMinutesZoneOtherProceedingsModel;
use App\Models\WorkshopMinutesZoneNoteVotingModel;
use App\Models\WorkshopMinutesZoneConcludingRemarksModel;

use App\Models\WorkshopMeetingsModel;
use App\Models\WorkshopMeetingDetailsModel;



class MeetingsController extends BaseController
{
    protected $clientModel;
    protected $shortCodeModel;
    protected $workshopMinutesZoneModel;
    protected $zoneHeadingModel;
    protected $zoneDetailsModel;
    protected $zonePresenceModel;
    protected $zoneChairpersonModel;
    protected $zoneQuorumModel;
    protected $zoneReadingNoticeModel;
    protected $zoneInitiateBusinessModel;
    protected $zoneResolutionsModel;
    protected $zoneOtherProceedingsModel;
    protected $zoneNoteVotingModel;
    protected $zoneConcludingRemarksModel;
    protected $workshopMeetingsModel;

    public function __construct()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }
        
        $this->clientModel = new ClientMaster();
        $this->shortCodeModel = new WorkshopMinutesShortCodeModel();
        $this->workshopMinutesZoneModel = new WorkshopMinutesZoneModel();
        $this->zoneHeadingModel = new WorkshopMinutesZoneHeadingModel();
        $this->zoneDetailsModel = new WorkshopMinutesZoneDetailsModel();
        $this->zonePresenceModel = new WorkshopMinutesZonePresenceModel();
        $this->zoneChairpersonModel = new WorkshopMinutesZoneChairpersonModel();
        $this->zoneQuorumModel = new WorkshopMinutesZoneQuorumModel();
        $this->zoneReadingNoticeModel = new WorkshopMinutesZoneReadingNoticeModel();
        $this->zoneInitiateBusinessModel = new workshopMinutesZoneInitiateBusinessModel();
        $this->zoneResolutionsModel = new WorkshopMinutesZoneResolutionsModel();
        $this->zoneOtherProceedingsModel = new WorkshopMinutesZoneOtherProceedingsModel();
        $this->zoneNoteVotingModel = new WorkshopMinutesZoneNoteVotingModel();
        $this->zoneConcludingRemarksModel = new WorkshopMinutesZoneConcludingRemarksModel();
        $this->workshopMeetingsModel = new WorkshopMeetingsModel();
    }


        public function meetingList()
{
    $session = session();
    $usrMrId = $session->get('usr_mr_id');
    $clientId = $session->get('selected_client_id');
    $cm_id = $clientId; // Assuming 'cm_id' refers to selected client

    $data['clientData'] = $this->clientModel->getClientsByMrId($usrMrId);
    $data['zones'] = $this->workshopMinutesZoneModel->orderBy('order_no', 'ASC')->findAll();
    $data['zoneHeadingData'] = $this->zoneHeadingModel->findAll();
    $data['zoneDetailsData'] = $this->zoneDetailsModel->getZoneDetailsWithShortCodes();
    $data['zonePresenceData'] = $this->zonePresenceModel->findAll();
    $zoneChairpersonData = $this->zoneChairpersonModel->findAll(); // You might want to assign this to $data if needed

    $db = \Config\Database::connect();
    $builder = $db->table('ekm_director_qk_txn dqt');
    $builder->select('dm.dm_id, dm.dm_name, dm.dm_nick_name');
    $builder->join('ekm_director_master dm', 'dm.dm_id = dqt.dm_id');
    $builder->where('dqt.cm_id', $cm_id);
    $builder->groupBy('dm.dm_id');
    $query = $builder->get();
    $data['directorListData'] = $query->getResultArray();


    $builder = $db->table('ekm_auditor_qk_bm aqt');
    $builder->select('am.am_id, am.aud_name');
    $builder->join('auditor_master am', 'am.am_id = aqt.am_id');
    $builder->where('aqt.cm_id', $cm_id);
    $builder->groupBy('am.am_id');
    $data['auditorListData'] = $builder->get()->getResultArray();



    $data['meetingData'] = $this->workshopMeetingsModel->getMeetingsWithUserByClientId($clientId);

    return view('meetingsSettings/meetingsList', $data);
}


    public function saveMeetingHeading()
{
    $meeting_id = $this->request->getPost('meeting_id');
    $meeting_title = $this->request->getPost('meeting_title');
    $heading_id = $this->request->getPost('meeting_heading');
    $cm_id = $this->request->getPost('cm_id');
    $zone_id = 1;

    $rules = [
        'meeting_title' => 'required',
        'cm_id' => 'required'
    ];

    $messages = [
        'meeting_title' => [
            'required' => 'Meeting title is required.',
        ],
        'cm_id' => [
            'required' => 'Client is required.',
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $session = session();
    $data = [
        'cm_id'      => $cm_id,
        'heading_id' => $heading_id,
        'heading'    => $meeting_title,
    ];

    if ($meeting_id > 0) {
        // ✅ UPDATE existing record
        $data['updated_by'] = $session->get('usr_mr_id');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->workshopMeetingsModel->update($meeting_id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Meeting heading updated successfully',
            'meeting_id' => $meeting_id
        ]);
    } else {
        // ✅ INSERT new record
        $data['created_by'] = $session->get('usr_mr_id');
        $data['created_at'] = date('Y-m-d H:i:s');

        $insertId = $this->workshopMeetingsModel->insert($data, true);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Meeting heading saved successfully',
            'insert_id' => $insertId
        ]);
    }
}



public function saveMeetingDetails()
{
    $postData = $this->request->getPost();

    $errors = [];
    $validData = [];

    $meeting_id = $this->request->getPost('meeting_id');
    $zone_id = 2; // fixed
    $created_by = session()->get('usr_mr_id');

    $workshopMeetingDetailsModel = new \App\Models\WorkshopMeetingDetailsModel();

    foreach ($postData as $key => $value) {
        if (strpos($key, 'input') === 0) {
            $zd_id = (int) str_replace('input', '', $key);
            $variableDetails = $this->zoneDetailsModel->find($zd_id);

            if ($variableDetails) {
                $label = $variableDetails['zd_variable'];

                if (empty($value)) {
                    $errors[$key] = "$label is required.";
                } else {
                    // Check if record exists
                    $existing = $workshopMeetingDetailsModel
                        ->where([
                            'meeting_id' => $meeting_id,
                            'zone_id' => $zone_id,
                            'refference_id' => $zd_id
                        ])
                        ->first();

                    $data = [
                        'meeting_id'     => $meeting_id,
                        'zone_id'        => $zone_id,
                        'refference_id'  => $zd_id,
                        'details'        => $value,
                        'updated_by'     => $created_by,
                        'updated_at'     => date('Y-m-d H:i:s')
                    ];

                    if ($existing) {
                        // Update existing record
                        $workshopMeetingDetailsModel
                            ->where('id', $existing['id'])
                            ->set($data)
                            ->update();
                    } else {
                        // Insert new record
                        $data['created_by'] = $created_by;
                        $data['created_at'] = date('Y-m-d H:i:s');
                        $workshopMeetingDetailsModel->insert($data);
                    }
                }
            }
        }
    }

    if (!empty($errors)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $errors
        ]);
    }

    return $this->response->setJSON(['status' => 'success']);
}


public function getMeetingZoneDetails($meeting_id, $zone_id)
{
    $model = new \App\Models\WorkshopMeetingDetailsModel();
    
    $data = $model
        ->where('meeting_id', $meeting_id)
        ->where('zone_id', $zone_id)
        ->findAll();

    return $this->response->setJSON([
        'status' => 'success',
        'data' => $data
    ]);
}


public function saveMeetingPresense()
{
    $postData = $this->request->getPost();

    $errors = [];
    $validData = [];

    $meeting_id = $this->request->getPost('meeting_id');
    $presense_template = $this->request->getPost('presense_template');
    $meeting_presense = $this->request->getPost('meeting_presense');
    $cm_id = $this->request->getPost('cm_id');
    $zone_id = 3; // fixed
    $created_by = session()->get('usr_mr_id');

    // reuired vaidation for meeting presense
    if (empty($meeting_presense)) {
        $errors['meeting_presense'] = "Meeting presense is required.";
    }
    
    if (!empty($errors)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $errors
        ]);
    }

    $workshopMeetingDetailsModel = new \App\Models\WorkshopMeetingDetailsModel();
    // Check if record exists
    $existing = $workshopMeetingDetailsModel
                        ->where([
                            'meeting_id' => $meeting_id,
                            'zone_id' => $zone_id
                        ])
                        ->first();

                        $data = [
                        'meeting_id'     => $meeting_id,
                        'zone_id'        => $zone_id,
                        'refference_id'  => $presense_template,
                        'details'        => $meeting_presense,
                        'updated_by'     => $created_by,
                        'updated_at'     => date('Y-m-d H:i:s')
                    ];

                    if ($existing) {
                        // Update existing record
                        $workshopMeetingDetailsModel
                            ->where('id', $existing['id'])
                            ->set($data)
                            ->update();
                    } else {
                        // Insert new record
                        $data['created_by'] = $created_by;
                        $data['created_at'] = date('Y-m-d H:i:s');
                        $workshopMeetingDetailsModel->insert($data);
                    }

    if (!empty($errors)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $errors
        ]);
    }

    return $this->response->setJSON(['status' => 'success']);
}


public function meetingPrint($meeting_id)
{
    $db = \Config\Database::connect();

    // Get main meeting heading
    $meeting = $db->table('workshop_meetings')
                  ->where('meeting_id', $meeting_id)
                  ->get()
                  ->getRowArray();

    // If meeting not found
    if (!$meeting) {
        return redirect()->back()->with('error', 'Meeting not found.');
    }

    // Get all related details
    $details = $db->table('workshop_meetings_details d')
    ->select('d.*, zd.zd_variable')
    ->join('workshop_minutes_zone_details zd', 'd.refference_id = zd.zd_id', 'left')
    ->where('d.meeting_id', $meeting_id)
    ->where('d.zone_id', 2)
    ->orderBy('d.refference_id', 'asc')
    ->get()
    ->getResultArray();


    // Get all related presense
    $presense = $db->table('workshop_meetings_details')
                  ->where('meeting_id', $meeting_id)
                  ->where('zone_id', 3)
                  ->orderBy('refference_id', 'asc')
                  ->get()
                  ->getResultArray();

    // Pass data to the print view
    return view('meetingsSettings/print_view', [
        'meeting' => $meeting,
        'details' => $details,
        'presense' => $presense
    ]);
}









}
?>