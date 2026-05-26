<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEkmMasterRegTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'mr_id' => [
                'type'           => 'BIGINT',
                'auto_increment' => true,
                'null'       => false,
            ],
            'mr_Usr_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'unique'     => true,
            ],
            'mr_passkey' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
                'null'       => false,
            ],
            'mr_company_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'mr_dof' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'mr_gstin' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
                'null'       => true,
            ],
            'mr_pan' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'mr_tan' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'mr_esic' => [
                'type'       => 'VARCHAR',
                'constraint' => 17,
                'null'       => true,
            ],
            'mr_epf' => [
                'type'       => 'VARCHAR',
                'constraint' => 12,
                'null'       => true,
            ],
            'mr_add1' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_add2' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_add3' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_state' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mr_pin_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
                'null'       => true,
            ],
            'mr_contact_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 225,
                'null'       => true,
            ],
            'mr_contact_no' => [
                'type'       => 'VARCHAR',
                'constraint' => 12,
                'null'       => true,
            ],
            'mr_contact_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'mr_Is_Email_Verified' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
                'null'       => true,
            ],
            'mr_date_reg' => [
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

        
        $this->forge->addPrimaryKey('mr_id');

        $this->forge->createTable('ekm_master_reg');
    }

    public function down()
    {
        $this->forge->dropTable('ekm_master_reg');
    }
}
