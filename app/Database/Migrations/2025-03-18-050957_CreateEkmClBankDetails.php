<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClBankDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'clb_bnk_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
            'clb_bnk_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'clb_bnk_ifsc_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 11,
                'null'       => true,
            ],
            'clb_bnk_branch' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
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

        
        $this->forge->addPrimaryKey('clb_bnk_id');

        $this->forge->addForeignKey('cm_id', 'ekm_client_master', 'cm_id', 'CASCADE', 'CASCADE');

         $this->forge->addForeignKey('mr_id', 'ekm_master_reg', 'mr_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('ekm_cl_bank_details');
    }

    public function down()
    {
        $this->forge->dropTable('ekm_cl_bank_details');
    }
}
