<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Modifydelete extends Migration
{
    public function up()
    {
        $field = [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ];

        $this->forge->modifyColumn('employees', $field);
    }

    public function down()
    {
        //
    }
}
