<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RoleMaster;
use App\Models\Role;
use App\Models\RolePath;
use App\Models\RolePermission;

class UserRole extends BaseController
{
    public function index()
    {
        //
    }

    public function userRolesList(){

   $db = \Config\Database::connect();

    $builder = $db->table('ekm_role');

    $builder->select('ekm_role.*, ekm_role_master.role_m_name');

    $builder->join('ekm_role_master', 'ekm_role_master.role_m_id = ekm_role.rol_m_id', 'left');

    $query = $builder->get();

    $roleData = $query->getResultArray();

   

      return view ('Users/users-role-list',[
        'roleData' => $roleData
      ]);

    }

     public function userRolesCreate(){

        $roleMasterModel = new RoleMaster();

        $rolePathModel = new RolePath();

        $roleMasterData = $roleMasterModel->findAll();

        $rolePathData = $rolePathModel->findAll();

        return view ('Users/users-role-create',[

            'roleMasterData' => $roleMasterData,

            'rolePathData'  => $rolePathData
        ]);

    }


 public function roleSave()
{
    if (!$this->request->isAJAX()) {
        return redirect()->back()->with('error', 'Invalid request type');
    }

    $roleModel = new \App\Models\Role();

    $roleType = $this->request->getPost('roleType');

    $name = $this->request->getPost('name');

    if (empty($name) || empty($roleType)) 
    {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'All fields are required!'
        ]);
    }

    $data = [
        'rol_m_id' => $roleType,

        'rol_r_name' => $name,
    ];

    if ($roleModel->insert($data)) 
    {
        return $this->response->setJSON([

            'status' => 'success',

            'message' => 'Role saved successfully!',

            'insertID' => $roleModel->getInsertID()
        ]);
    } else {
        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'Role not saved!'
        ]);
    }
}

 public function roleUpdate()
{
    $roleId = $this->request->getPost('roleId');

    $roleType = $this->request->getPost('roleType');

    $name = $this->request->getPost('name');

    if (empty($roleId) || empty($roleType) || empty($name)) {

        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'All fields are required.'
        ]);
    }

    $roleModel = new Role();

    $data = [
        'rol_m_id' => $roleType,

        'rol_r_name' => $name
    ];

    if ($roleModel->update($roleId, $data)) {

        return $this->response->setJSON([

            'status' => 'success',

            'message' => 'Role updated successfully.'
        ]);
    } else {
        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'Failed to update role.',

            'errors' => $roleModel->errors()
        ]);
    }
}




public function permissionSave()
{
    if (!$this->request->isAJAX()) 
    {
        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'Invalid request type'
        ]);
    }

    $perModel = new RolePermission();

    $roleId = $this->request->getPost('roleId');

    $role_path_id = $this->request->getPost('role_path_id');

    $permission = $this->request->getPost('permissions');  

   

    if (empty($roleId) || empty($role_path_id) || empty($permission)) {

        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'Missing required fields',

            'data' => [

                'roleId' => $roleId,

                'role_path_id' => $role_path_id,

                'permissions' => $permission
            ]
        ]);
    }

  $rolePathModel = new RolePath();

  $rolePathData = $rolePathModel->where('rol_p_id',$role_path_id)->first();
  


    $data = [
        'rol_permission_name' => $rolePathData['rol_p_name'],

        'rol_permission_path' => $rolePathData['rol_p_path'],

        'rol_permission_r_id' => $roleId,

        'rol_permission_path_id' => $role_path_id,

        'rol_permission_p' => $permission,
    ];

    

    if ($perModel->insert($data))
     {
        return $this->response->setJSON([

            'status' => 'success',

            'message' => 'Permission saved successfully!',

            'data' => $data
        ]);
    } else {
        return $this->response->setJSON([

            'status' => 'error',

            'message' => 'Permission not saved!',

            'errors' => $perModel->errors()
        ]);
    }
}



public function permissionUpdate()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid request type'
        ]);
    }

    $perModel = new RolePermission();

    $permissionId = $this->request->getPost('role_permission_id');
    $permission = $this->request->getPost('permissions');

    if (empty($permissionId) || empty($permission)) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Missing required fields'
        ]);
    }

    $data = [
        'rol_permission_p' => $permission
    ];


    if ($perModel->where('rol_permission_path_id',$permissionId)) {
        $perModel->update($permissionId, $data);
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Permission updated successfully!'
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to update permission!',
            'errors' => $perModel->errors()
        ]);
    }
}



 public function userRolesEdit($id)
{

       $roleModel = new Role();

       $roleMasterModel = new RoleMaster();

        $rolePathModel = new RolePath();

        $rolePermissionModel = new RolePermission();

        $roleMasterData = $roleMasterModel->findAll();

        $rolePathData = $rolePathModel->findAll();

        $data = $roleModel->where('rol_r_id',$id)->first();

        

        $perData = $rolePermissionModel->where('rol_permission_r_id',$id)->findAll();


        return view ('Users/users-role-edit',[

            'roleMasterData' => $roleMasterData,

            'rolePathData'  => $rolePathData,

            'data' => $data,

            'perData' => $perData
        ]);
}




public function rolePermissionDelete($id)
{
    $roleModel = new Role();

    $perModel = new RolePermission();

    if ($roleModel->delete($id)) {
        
        $perModel->where('rol_permission_r_id',$id)->delete();

        return redirect()->to('/userRolesList')->with('success', 'Role deleted successfully.');
    } else {
        return redirect()->to('/userRolesList')->with('error', 'Failed to delete role.');
    }
}

}
