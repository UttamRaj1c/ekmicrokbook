<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\WorkshopMinutesDetails;
use App\Models\PrintZones;
use App\Models\PrintZonesValues;
use CodeIgniter\I18n\Time;

class MeetingTemp extends BaseController
{
    public function index()
    {
       //
    }

   public function MeetingTempList(){

    $workshopModel = new WorkshopMinutesDetails();

    $workshops = $workshopModel->findAll();

    return view('MeetingTemp/meeting_temp_list',
        [
            'workshops' => $workshops,
        ]);
   }

    public function MeetingTemp()
    {
         return view('MeetingTemp/meeting_temp');
    }

    public function printingZoneContents()
    {
         return view('MeetingTemp/printing_zone_content');
    }


   public function printZoneData()
   {
    $temp_title = $this->request->getPost('temp_name');  

    $print_zone_titles = $this->request->getPost('zone_name');  

   if (empty(trim($temp_title)) || empty($print_zone_titles) || !is_array($print_zone_titles) || in_array('', array_map('trim', $print_zone_titles)))
    {
    session()->setFlashdata('error', 'All Fields Are Required.');

    return redirect()->to(base_url('/meeting-tem'));
   }

    $workshopModel = new WorkshopMinutesDetails();

    $workshopData = [
        'wnd_title'        => $temp_title, 
        'wnd_creation_date'=> Time::now()->toDateTimeString(),
        'wnd_update_date'  => Time::now()->toDateTimeString(),
    ];

    if ($workshopModel->insert($workshopData)) 
    {
        $lastInsertedId = $workshopModel->insertID(); 

        $printZoneModel = new PrintZones();
        
        if (!empty($print_zone_titles) && is_array($print_zone_titles))
         {
            foreach ($print_zone_titles as $print_zone_title) 
            {
                if (!empty($print_zone_title)) {
                    $printZoneData = [
                        'wmd_id'     => $lastInsertedId,
                        'wmdp_title' => $print_zone_title,
                        'wmdp_seq'   => 0,
                    ];
                    $printZoneModel->insert($printZoneData);
                }
            }
        }

        session()->setFlashdata('success', 'Created successfully!');

        return redirect()->to(base_url('/printZoneContent/'. $lastInsertedId));

    } else 
    {
        session()->setFlashdata('error', 'Failed to insert data.');
        return redirect()->back();
    }
}
   public function editTempZone($id)
   {

    $workshopModel = new WorkshopMinutesDetails();

    $printZoneModel = new PrintZones();

    $workshopData = $workshopModel->find($id);

    if (!$workshopData) {
        
        session()->setFlashdata('error', 'Workshop not found.');
    }

    $printZones = $printZoneModel->where('wmd_id', $id)->findAll();

    return view('MeetingTemp/meeting_temp_edit', [
    'workshopData' => $workshopData,
    'printZones' => $printZones
     ]);
   }


   public function deleteTemp($id)
{
     

    if (!$id) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Template ID not provided.'
        ]);
    }

    $tempModel    = new WorkshopMinutesDetails();
    $zoneModel    = new PrintZones();
    $contentModel = new PrintZonesValues();

    
    $template = $tempModel->find($id);
    if (!$template) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Template not found.'
        ]);
    }

    // Delete Template
    if ($tempModel->delete($id)) {

        
        $zoneModel->where('wmd_id', $id)->delete();
        $contentModel->where('wmd_id', $id)->delete();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Template and associated data deleted successfully.'
        ]);
    }

    return $this->response->setJSON([
        'success' => false,
        'message' => 'Failed to delete template.'
    ]);
}



public function updatePrintZoneData()
{
    $temp_title = $this->request->getPost('temp_name'); 
    $print_zone_titles = $this->request->getPost('zone_name'); 
    $printZoneIds = $this->request->getPost('zone_id'); 
    $workshop_id = $this->request->getPost('workshop_id');  



    if (empty($temp_title) || empty($print_zone_titles) || empty($workshop_id)) {
        session()->setFlashdata('error', 'All fields are required.');
        return redirect()->back();
    }

    $workshopModel = new WorkshopMinutesDetails();
    $printZoneModel = new PrintZones();

    
    $workshopData = [
        'wnd_title'       => $temp_title,
        'wnd_update_date' => Time::now()->toDateTimeString(),  
    ];

    if ($workshopModel->update($workshop_id, $workshopData)) {
        
        if (!empty($print_zone_titles) && is_array($print_zone_titles)) {

            foreach ($print_zone_titles as $index => $print_zone_title) {

                if (!empty($print_zone_title)) { 

                    $printZoneData = [
                        'wmd_id'     => $workshop_id,  
                        'wmdp_title' => $print_zone_title,  
                        'wmdp_seq'   => 0, 
                    ];

                    if (!empty($printZoneIds[$index])) {
                        
                        $printZoneModel->update($printZoneIds[$index], $printZoneData);
                    } else {
                        
                        $printZoneModel->insert($printZoneData);
                    }
                }
            }
        }

        session()->setFlashdata('success', 'Updated successfully!');
        return redirect()->to(base_url('/printZoneContent/' . $workshop_id));
    } else {
        session()->setFlashdata('error', 'Failed to update data.');
        return redirect()->back();
    }
}

 public function updateZone()
{
    $zoneId = $this->request->getPost('zoneId');
    $zoneName = $this->request->getPost('zoneName');

    // Optional: Check if inputs are valid
    if (empty($zoneId) || empty($zoneName)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Zone ID and name are required.',
        ]);
    }

    $printZoneModel = new PrintZones();

    $zoneData = $printZoneModel->find($zoneId);

    if ($zoneData) {
        $data = ['wmdp_title' => $zoneName];

        if ($printZoneModel->update($zoneId, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Zone updated successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update zone.',
            ]);
        }
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Zone not found.',
        ]);
    }
}



  public function deleteZone($id)
{
    $printZoneModel = new PrintZones();

    $zone = $printZoneModel->find($id);

    if (!$zone) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Zone not found.'
        ]);
    }

    if ($printZoneModel->delete($id)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Zone deleted successfully.'
        ]);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete zone.'
        ]);
    }
}


   

 public function printZoneContent($lastInsertedId = null)
{
    
    $workshopModel = new WorkshopMinutesDetails();
    $printZoneModel = new PrintZones();

    
    $workshopData = null;
    if ($lastInsertedId) {
        
        $workshopData = $workshopModel->where('wmd_id', $lastInsertedId)->first();
    }

   
    $printZones = [];
    if ($workshopData) {
       
        $printZones = $printZoneModel->where('wmd_id', $lastInsertedId)->findAll();
    }

    
    return view('MeetingTemp/printing_zone_content', [
        'printZones' => $printZones,
        'workshopData' => $workshopData, 
    ]);
}


  public function saveZoneContent()
{
    $zoneId = $this->request->getPost('print_zone');
    $captions = $this->request->getPost('caption');
    $variables = $this->request->getPost('variable');
    $types = $this->request->getPost('type');

    $printZoneModel = new \App\Models\PrintZones();
    $printZoneValueModel = new \App\Models\PrintZonesValues();

    $zone = $printZoneModel->find($zoneId);
    if (!$zone) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid Print Zone selected.'
        ]);
    }

    $successCount = 0;

    for ($i = 0; $i < count($captions); $i++) {
        $data = [
            'wmdp_id'        => $zoneId,
            'wmd_id'         => $zone['wmd_id'],
            'wmpzv_caption'  => $captions[$i],
            'wmpzv_formula'  => $variables[$i],
            'wmpzv_value'    => $types[$i],
        ];


        if ($printZoneValueModel->insert($data)) {
            $successCount++;
        }
    }

    return $this->response->setJSON([
        'success' => true,
        'message' => "saved successfully."
    ]);
}






}
