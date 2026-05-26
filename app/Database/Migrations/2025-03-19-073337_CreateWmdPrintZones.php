<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWmdPrintZones extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'wmdp_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'wmd_id' => [
                'type'           => 'BIGINT',
                'null'       => true,
                
            ],
            'wmdp_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'wmdp_seq' => [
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

        
        $this->forge->addPrimaryKey('wmdp_id');

         $this->forge->addForeignKey('wmd_id', 'workshop_minutes_details', 'wmd_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('wmd_print_zones');
    }

    public function down()
    {
        $this->forge->dropTable('wmd_print_zones');
    }
}
