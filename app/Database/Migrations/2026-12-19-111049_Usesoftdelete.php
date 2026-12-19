<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usesoftdelete extends Migration
{
    public function up()
    {
        //
        $field = [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ]
        ];

        $this->forge->addColumn('employees', $field);
    }

    public function down()
    {
        //
    }
}
