<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkshopMinutesZoneModel extends Model
{
    protected $table      = 'workshop_minutes_zone';
    protected $primaryKey = 'id';

    protected $allowedFields = ['title', 'short_name', 'order_no'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllZones()
    {
        return $this->orderBy('order_no', 'ASC')->findAll();
    }

    // Update order of items (bulk update)
    public function updateOrder(array $orderIds)
    {
        foreach ($orderIds as $order => $id) {
            $this->update($id, ['order_no' => $order + 1]);
        }
        return true;
    }
}