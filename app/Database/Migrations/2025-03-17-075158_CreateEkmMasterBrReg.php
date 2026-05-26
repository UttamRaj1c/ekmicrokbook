<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmMasterBrReg extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'mr_br_id' => [
               'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'mr_br_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,  
            ],
            'mr_br_add1' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_br_add2' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_br_add3' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_br_state' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_br_pin' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
                'null'       => true,
            ],
            'mr_br_contact_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_br_contact_no' => [
                'type'       => 'VARCHAR',
                'constraint' => 12,
                'null'       => true,
            ],
            'mr_br_contact_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'mr_id' => [
                'type'       => 'BIGINT',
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

        $this->forge->addPrimaryKey('mr_br_id');

        
        $this->forge->addForeignKey('mr_id', 'ekm_master_reg', 'mr_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('ekm_master_br_reg');
    }

    public function down()
    {
     
        $this->forge->dropTable('ekm_master_br_reg');
    }
}
