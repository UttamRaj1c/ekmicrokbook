<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClAdd extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'cl_add_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'cl_add_1' => [
                'type'       => 'VARCHAR',
                'constraint' => 400,
                'null'       => true,
            ],
            'cl_add_2' => [
                'type'       => 'VARCHAR',
                'constraint' => 400,
                'null'       => true,
            ],
            'cl_add_3' => [
                'type'       => 'VARCHAR',
                'constraint' => 400,
                'null'       => true,
            ],
            'cl_state' => [
                'type'       => 'VARCHAR',
                'constraint' => 225,
                'null'       => true,
            ],
            'cl_pin_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
                'null'       => true,
            ],
            'cl_active_date' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'cl_set_add_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'cm_id' => [
                'type'       => 'BIGINT',
                'null'       => true,
            ],
            'mr_id' => [
                'type'           => 'BIGINT',
                'null'       => true,
                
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

        
        $this->forge->addPrimaryKey('cl_add_id');

         $this->forge->addForeignKey('cm_id', 'ekm_client_master', 'cm_id', 'CASCADE', 'CASCADE');

         $this->forge->addForeignKey('mr_id', 'ekm_master_reg', 'mr_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('ekm_cl_add');
    }

    public function down()
    {
          $this->forge->dropTable('ekm_cl_add');
    }
}
