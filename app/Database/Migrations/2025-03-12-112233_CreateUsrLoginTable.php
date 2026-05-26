<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsrLoginTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'usr_li_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'usr_mr_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'usr_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
                'null'       => true,
            ],
            'usr_pass' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'usr_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 225,
                'null'       => true,
            ],
            'usr_active' => [
                'type'       => 'VARCHAR',
                'constraint' => 225,
                'null'       => true,
            ],
            'usr_date_reg' => [
                'type'       => 'DATETIME',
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

        
        $this->forge->addPrimaryKey('usr_li_id');

        $this->forge->createTable('usr_login');
    }

    public function down()
    {
         $this->forge->dropTable('usr_login');
    }
}
