<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorksshopMinutesDetails extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'wmd_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'wnd_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'wnd_creation_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
             'wnd_update_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
            
        ]);

        
        $this->forge->addPrimaryKey('wmd_id');

        $this->forge->createTable('workshop_minutes_details');
    }

    public function down()
    {
       $this->forge->dropTable('workshop_minutes_details');
    }
}
