<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdatePhone extends Migration
{
    public function up()
    {
        $field = [
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false
            ]
        ];
        $this->forge->modifyColumn('employeedata', $field);
    }

    public function down()
    {
        $field = [
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 5,
                'null' => false
            ]
        ];
        $this->forge->modifyColumn('employeedata', $field);
    }
}
