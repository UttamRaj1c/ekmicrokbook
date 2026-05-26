<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;

class UserApi extends BaseController
{
    use ResponseTrait;

    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // GET: /api/users
    public function index()
    {
        try {
            $data = $this->model->findAll();
            return $this->respond($data);
        } catch (\Throwable $e) {
            return $this->failServerError($e->getMessage());
        }
    }

    // GET: /api/users/{id}
    public function show($id = null)
    {
        try {
            if (!$id) return $this->failValidationError("ID is required");

            $data = $this->model->find($id);
            if (!$data) return $this->failNotFound("User not found");

            return $this->respond($data);
        } catch (\Throwable $e) {
            return $this->failServerError($e->getMessage());
        }
    }

    // POST: /api/users
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);

            if ($this->model->insert($data)) {
                $data['id'] = $this->model->getInsertID(); // optional: return inserted ID
                return $this->respondCreated($data);
            }

            return $this->failValidationErrors($this->model->errors());
        } catch (\Throwable $e) {
            return $this->failServerError($e->getMessage());
        }
    }

    // PUT: /api/users/{id}
    public function update($id = null)
    {
        try {
            if (!$id) return $this->failValidationError("ID is required");

            $data = $this->request->getJSON(true);

            if ($this->model->update($id, $data)) {
                return $this->respond([
                    'message' => 'User updated successfully',
                    'data' => $data
                ]);
            }

            return $this->failValidationErrors($this->model->errors());
        } catch (\Throwable $e) {
            return $this->failServerError($e->getMessage());
        }
    }

    // DELETE: /api/users/{id}
    public function delete($id = null)
    {
        try {
            if (!$id) return $this->failValidationError("ID is required");

            if ($this->model->delete($id)) {
                return $this->respondDeleted(['id' => $id]);
            }

            return $this->failNotFound("User not found");
        } catch (\Throwable $e) {
            return $this->failServerError($e->getMessage());
        }
    }
}
