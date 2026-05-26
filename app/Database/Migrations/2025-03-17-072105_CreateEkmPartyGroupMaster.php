<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmPartyGroupMaster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'gm_pt_gr_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'gm_pt_gr_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'gm_pt_seq' => [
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

        
        $this->forge->addPrimaryKey('gm_pt_gr_id');

        $this->forge->createTable('ekm_party_group_master');
    }

    public function down()
    {
         $this->forge->dropTable('ekm_party_group_master');
    }
}
