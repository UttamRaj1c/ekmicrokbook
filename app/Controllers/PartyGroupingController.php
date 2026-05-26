<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PartyGroupMaster;

class PartyGroupingController extends BaseController
{
    public function index()
    {
        //
    }


 public function partyGroupAdd(){

      $session = session();

        $mrId     = $session->get('usr_mr_id');

        $model = new PartyGroupMaster();

        $groupData = $model->where('mr_id',$mrId)->findAll();

        return view('PartyGroupMaster/partyGroupMaster',['groupData' => $groupData]);
    }


  public function partyGroupSave()
{
    $session = session();

    $mrId = $session->get('usr_mr_id');

    

    $request = $this->request;

    $category = $request->getPost('categoryName'); 

    $id = $request->getPost('cateId');

    $model = new PartyGroupMaster();

    if (empty($category)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Category name is required.',
        ]);
    }

    $data = [
        'pt_gr_cate_name' => $category,
        'mr_id' => $mrId,
    ];

    if ($id) {
       
        $existing = $model->where(['pt_gr_id' => $id, 'mr_id' => $mrId])->first();



        if ($existing) {
            $model->update($id, $data);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Group Category updated successfully.',
                'data'    => ['id' => $id]
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Group Category not found for update.',
            ]);
        }
    } else {
        
        return $this->response->setJSON([
                'success' => false,
                'message' => 'Only for Update. Not Add New Group Category',
            ]);
      
    }
}




public function deleteGroupCate(){

    $request = $this->request;

    $id = $request->getPost('id');

    $model = new PartyGroupMaster();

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
