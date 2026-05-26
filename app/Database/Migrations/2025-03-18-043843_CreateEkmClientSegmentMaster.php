<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClientSegmentMaster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'csm_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'csm_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'ty_ct_seq' => [
                'type'       => 'INT',
                'constraint' => 11,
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

        
        $this->forge->addPrimaryKey('csm_id');

        $this->forge->createTable('ekm_client_segment_master');
    }

    public function down()
    {
          $this->forge->dropTable('ekm_client_segment_master');
    }
}
