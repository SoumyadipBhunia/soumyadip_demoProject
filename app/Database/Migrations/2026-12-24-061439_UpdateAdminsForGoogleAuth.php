<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateAdminsForGoogleAuth extends Migration
{
    public function up()
    {

        $addFields = [
            'google_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'email',
            ],
        ];
        $this->forge->addColumn('admins', $addFields);


        $modifyFields = [
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ];
        $this->forge->modifyColumn('admins', $modifyFields);
    }

    public function down()
    {
        //
    }
}
