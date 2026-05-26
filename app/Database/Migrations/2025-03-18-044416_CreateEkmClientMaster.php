<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmClientMaster extends Migration
{
    public function up()
    {
         $this->forge->addField([
          'cm_id' => [
                'type'           => 'BIGINT',
                'null'       => false,
                'auto_increment' => true,
            ],
             'mr_id' => [
                'type'           => 'BIGINT',
                'null'       => true,
                
            ],
            'cm_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'cm_nick_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'cm_gstin' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
                'null'       => true,
            ],
            'cm_pan' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'cm_tan' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'cm_credit_period' => [
                'type'       => 'INT',
                'constraint' => 50,
                'null'       => true,
            ],
            'cm_contact_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'cm_contact_no' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
                'null'       => true,
            ],
            'cm_email_ids' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'cm_balance' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'csm_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'null'       => true,
            ],
            'ty_ct_tp_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'null'       => true,
            ],
            'gm_pt_gr_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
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

        
        $this->forge->addPrimaryKey('cm_id');

        $this->forge->addForeignKey('mr_id', 'ekm_master_reg', 'mr_id', 'CASCADE', 'CASCADE');

        $this->forge->addForeignKey('csm_id', 'ekm_client_segment_master', 'csm_id', 'CASCADE', 'CASCADE');

        $this->forge->addForeignKey('ty_ct_tp_id', 'ekm_client_type_master', 'ty_ct_tp_id', 'CASCADE', 'CASCADE');

        $this->forge->addForeignKey('gm_pt_gr_id', 'ekm_party_group_master', 'gm_pt_gr_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('ekm_client_master');
    }

    public function down()
    {
         $this->forge->dropTable('ekm_client_master');
    }
}
