<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWmdPrintZonesValues extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'wmdp_v_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'wmdp_id' => [
                'type'           => 'BIGINT',
                'null'       => true,
                
            ],
            'wmd_id' => [
                'type'           => 'BIGINT',
                'null'       => true,
                
            ],
            'wmpzv_caption' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'wmpzv_formula' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'wmpzv_value' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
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

        
        $this->forge->addPrimaryKey('wmdp_v_id');

         $this->forge->addForeignKey('wmd_id', 'workshop_minutes_details', 'wmd_id', 'CASCADE', 'CASCADE');

          $this->forge->addForeignKey('wmdp_id', 'wmd_print_zones', 'wmdp_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('wmd_print_zones_values');
    }

    public function down()
    {
        $this->forge->dropTable('wmd_print_zones_values');
    }
}
