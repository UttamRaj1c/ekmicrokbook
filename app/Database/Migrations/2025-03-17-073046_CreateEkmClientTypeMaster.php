<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClientTypeMaster extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'ty_ct_tp_id' => [
               'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'ty_ct_tp_name' => [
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

        
        $this->forge->addPrimaryKey('ty_ct_tp_id');

        $this->forge->createTable('ekm_client_type_master');
    }

    public function down()
    {
        $this->forge->dropTable('ekm_client_type_master');
    }
}
