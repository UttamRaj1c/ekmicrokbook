<?php

namespace App\Controllers;

use App\Controllers\BaseController;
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


class MinutesSettingsController extends BaseController
{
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


    


    public function __construct()
    {
        $session = session();
        $usrMrId = $session->get('usr_mr_id');

        if (!$usrMrId || $usrMrId <= 0) {
            header('Location: ' . base_url('sign-in'));
            exit();
        }
        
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
    }

    public function index()
    {
        $data['zones'] = $this->workshopMinutesZoneModel->orderBy('order_no', 'ASC')->findAll();
        return view('minutesSettings/minutesSettings', $data);
    }

    public function minutesZoneSettings()
    {

        $encodedId = $this->request->getGet('zone');

        $padded = str_pad($encodedId, strlen($encodedId) + (4 - strlen($encodedId) % 4) % 4, '=');
        $standardBase64 = strtr($padded, '-_', '+/');
        $zoneId = base64_decode($standardBase64);

        $shortCodeData = $this->shortCodeModel->findAll();
        $zoneData = $this->workshopMinutesZoneModel->find($zoneId);

        if ($zoneId == 1) {
            $zoneHeadingData = $this->zoneHeadingModel->findAll();
            return view('minutesSettings/minutesZoneHeadingSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneHeadingData' => $zoneHeadingData]);
        } elseif ($zoneId == 2) {
            $zoneDetailsData = $this->zoneDetailsModel->getZoneDetailsWithShortCodes();
            return view('minutesSettings/minutesZoneDetailsSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneDetailsData' => $zoneDetailsData]);
        } elseif ($zoneId == 3) {
            $zonePresenceData = $this->zonePresenceModel->findAll();
            return view('minutesSettings/minutesZonePresenceSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zonePresenceData' => $zonePresenceData]);
        } elseif ($zoneId == 4) {
            $zoneChairpersonData = $this->zoneChairpersonModel->findAll();
            return view('minutesSettings/minutesZoneChairpersonSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneChairpersonData' => $zoneChairpersonData]);
        } elseif ($zoneId == 5) {
            $zoneQuorumData = $this->zoneQuorumModel->findAll();
            return view('minutesSettings/minutesZoneQuorumSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneQuorumData' => $zoneQuorumData]);
        } elseif ($zoneId == 6) {
            $zoneReadingNoticeModel = $this->zoneReadingNoticeModel->findAll();
            return view('minutesSettings/minutesZoneReadingNoticeSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneReadingNoticeModel' => $zoneReadingNoticeModel]);
        } elseif ($zoneId == 7) {
            $zoneInitiateBusinessData = $this->zoneInitiateBusinessModel->findAll();
            return view('minutesSettings/minutesZoneInitiateBusinessSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneInitiateBusinessData' => $zoneInitiateBusinessData]);
        } elseif ($zoneId == 8) {
            $zoneResolutionsData = $this->zoneResolutionsModel->findAll();
            return view('minutesSettings/minutesZoneResolutionsSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneResolutionsData' => $zoneResolutionsData]);
        } elseif ($zoneId == 9) {
            $zoneOtherProceedingsData = $this->zoneOtherProceedingsModel->findAll();
            return view('minutesSettings/minutesZoneOtherProceedingsSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneOtherProceedingsData' => $zoneOtherProceedingsData]);
        } elseif ($zoneId == 10) {
            $zoneNoteVotingData = $this->zoneNoteVotingModel->findAll();
            return view('minutesSettings/minutesZoneNoteVotingSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneNoteVotingData' => $zoneNoteVotingData]);
        } elseif ($zoneId == 11) {
            $zoneConcludingRemarksData = $this->zoneConcludingRemarksModel->findAll();
            return view('minutesSettings/minutesZoneConcludingRemarksSettings', ['zoneData' => $zoneData, 'shortCodeData' => $shortCodeData, 'zoneConcludingRemarksData' => $zoneConcludingRemarksData]);
        } else {
            echo "Not found";
        }
    }

    public function saveMinutesZoneHeading()
    {
        // Only respond to AJAX requests
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'zoneId' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $zoneId = $this->request->getPost('zoneId');
        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneHeadingModel
                ->where('zh_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists for this zone'
                ]);
            }

            $data = [
                'zh_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $existingZone = $this->zoneHeadingModel->find($zoneId);
            $this->zoneHeadingModel->insert($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone heading saved successfully!',
                'data' => $this->zoneHeadingModel->find($zoneId)
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function updateMinutesZoneHeading()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zh_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneHeadingModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function deleteMinutesZoneHeading()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneHeadingModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneDetails()
    {
        // Only respond to AJAX requests
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }



        $rules = [
            'code' => 'required',
            'variable'             => 'required'
        ];

        $messages = [
            'variable'         => ['required' => 'Variable is required.'],
            'code'             => ['required' => 'Code is required.']
        ];


        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }


        $code = $this->request->getPost('code');
        $codeId = $this->request->getPost('codeId');
        $variable = $this->request->getPost('variable');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneDetailsModel
                ->where('zd_variable', $variable)
                ->where('zd_code_id', $codeId)
                ->where('zd_code', $code)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists for this details'
                ]);
            }

            $data = [
                'zd_variable' => $variable,
                'zd_code' => $code,
                'zd_code_id' => $codeId,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneDetailsModel->insert($data);
            $zoneId = $this->zoneDetailsModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone heading saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneDetailsContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneDetailsModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZonePresence()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zonePresenceModel
                ->where('zp_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zp_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zonePresenceModel->insert($data);
            $zoneId = $this->zonePresenceModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone presence saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZonePresenceContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zonePresenceModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZonePresenceContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zp_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zonePresenceModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }



    public function saveMinutesZoneChairperson()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneChairpersonModel
                ->where('zc_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zc_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneChairpersonModel->insert($data);
            $zoneId = $this->zoneChairpersonModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone chairperson saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneChairpersonContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneChairpersonModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneChairpersonContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zc_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneChairpersonModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneQuorum()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneQuorumModel
                ->where('zq_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zq_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneQuorumModel->insert($data);
            $zoneId = $this->zoneQuorumModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone quorum saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneQuorumContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneQuorumModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneQuorumContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zq_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneQuorumModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }




    public function saveMinutesZoneReadingNotice()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneReadingNoticeModel
                ->where('zrn_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zrn_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneReadingNoticeModel->insert($data);
            $zoneId = $this->zoneReadingNoticeModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone reading notice saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneReadingNoticeContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneReadingNoticeModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneReadingNoticeContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zrn_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneReadingNoticeModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneInitiateBusiness()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneInitiateBusinessModel
                ->where('zib_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zib_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneInitiateBusinessModel->insert($data);
            $zoneId = $this->zoneInitiateBusinessModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone initiate business saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneInitiateBusinessContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneInitiateBusinessModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneInitiateBusinessContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zib_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneInitiateBusinessModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }


    public function saveMinutesZoneResolutions()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneResolutionsModel
                ->where('zr_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zr_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneResolutionsModel->insert($data);
            $zoneId = $this->zoneResolutionsModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone resolution saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneResolutionsContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneResolutionsModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneResolutionsContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zr_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneResolutionsModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneOtherProceeding()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneOtherProceedingsModel
                ->where('zop_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zop_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneOtherProceedingsModel->insert($data);
            $zoneId = $this->zoneOtherProceedingsModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone other proceeding content saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneOtherProceedingContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneOtherProceedingsModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneOtherProceedingContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zop_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneOtherProceedingsModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneNoteVoting()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneNoteVotingModel
                ->where('znv_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'znv_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneNoteVotingModel->insert($data);
            $zoneId = $this->zoneNoteVotingModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone note voting content saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneNoteVotingContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneNoteVotingModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneNoteVotingContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'znv_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneNoteVotingModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function saveMinutesZoneConcludingRemarks()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $rules = [
            'content' => 'required'
        ];

        $messages = [
            'content'         => ['required' => 'Content is required.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $content = $this->request->getPost('content');
        $userId = session()->get('usr_mr_id');

        try {
            $existingRecord = $this->zoneConcludingRemarksModel
                ->where('zcr_content', $content)
                ->countAllResults();

            if ($existingRecord > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This content already exists'
                ]);
            }

            $data = [
                'zcr_content' => $content,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->zoneConcludingRemarksModel->insert($data);
            $zoneId = $this->zoneConcludingRemarksModel->insertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone concluding remarks saved successfully!',
                'data' => $zoneId
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to save: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function deleteZoneConcludingRemarksContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $contentId = $this->request->getPost('id');

        try {
            if ($this->zoneConcludingRemarksModel->delete($contentId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content deleted successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateZoneConcludingRemarksContent()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|numeric',
            'content' => 'required|min_length[1]|max_length[5000]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
                'message' => 'Validation failed'
            ]);
        }

        $contentId = $this->request->getPost('id');
        $content = $this->request->getPost('content');

        try {
            $data = [
                'zcr_content' => $content,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->zoneConcludingRemarksModel->update($contentId, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Content updated successfully!'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update content'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }



}
