<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClComplaince extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'cl_comp_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'cl_comp_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'cl_comp_seq' => [
                'type'       => 'INT',
                'constraint' => 11,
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

        
        $this->forge->addPrimaryKey('cl_comp_id');

         $this->forge->addForeignKey('cm_id', 'ekm_client_master', 'cm_id', 'CASCADE', 'CASCADE');

         $this->forge->addForeignKey('mr_id', 'ekm_master_reg', 'mr_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('ekm_cl_complaince');
    }

    public function down()
    {
        $this->forge->dropTable('ekm_cl_complaince');
    }
}
