<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmShareType extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'sh_ty_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'ty_name' => [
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

        
        $this->forge->addPrimaryKey('sh_ty_id');

        $this->forge->createTable('ekm_share_type');
    }
    

    public function down()
    {
        $this->forge->dropTable('ekm_share_type');
    }
}
