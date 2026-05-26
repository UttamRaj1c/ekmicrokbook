<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PartyGroupMaster;
use App\Models\PartyGroupSubMaster;

class PartyGroupSubController extends BaseController
{
    public function index()
    {
        //
    }
    

    public function partyGroupSubAdd(){

        $session = session();

        $mrId  = $session->get('usr_mr_id');

        $partyGroupingModel = new PartyGroupMaster();

        $model = new PartyGroupSubMaster();

        $groupCateData = $partyGroupingModel->where('mr_id',$mrId)->findAll();

        $db = \Config\Database::connect();

        $builder = $db->table('ekm_party_group_sub_master sm');

        $builder->select('sm.*, gm.pt_gr_cate_name');

        $builder->join('ekm_party_group_master gm', 'gm.pt_gr_id = sm.pt_gr_id');

        $builder->where('sm.mr_id', $mrId);

        $subGroupData = $builder->get()->getResultArray();



        return view('PartyGroupSubMaster/partyGroupSubAdd',['groupCateData' => $groupCateData, 'subGroupData' => $subGroupData]);
    }

  public function savePartyGroupSub() 
{
    $session = session();
    $mrId = $session->get('usr_mr_id');

    $request = $this->request;

    $id = $request->getPost('subCateId'); 
    $category = $request->getPost('category');
    $subCategory = $request->getPost('subCategory');

    if (empty($category) || empty($subCategory)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Category and Sub Category are required.',
        ]);
    }

    $model = new PartyGroupSubMaster();

    // ✅ Check for duplicate name before insert/update
    $exists = $model->where('pt_gr_id', $category)
                    ->where('pt_gr_sub_name', $subCategory)
                    ->where('mr_id', $mrId);

    if (!empty($id)) {
        // Exclude current record from duplicate check during update
        $exists->where('pt_gr_sub_id !=', $id);
    }

    if ($exists->countAllResults() > 0) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Sub Category already exists under this category.',
        ]);
    }

    $data = [
        'pt_gr_id'        => $category,
        'pt_gr_sub_name'  => $subCategory,
        'mr_id'           => $mrId
    ];

    if (!empty($id)) {
        if ($model->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Sub Group Category updated successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update Sub Group Category.',
            ]);
        }
    } else {
        if ($model->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Sub Group Category saved successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to insert Sub Group Category.',
            ]);
        }
    }
}




public function deleteGroupSubCate(){

    $request = $this->request;

    $id = $request->getPost('id');

    $model = new PartyGroupSubMaster();

    if($model->delete($id)){

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Group Categories delete successfully.',
        ]);

    }else{

         return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed Group Categories Delete.',
        ]);

    }


}
















}
