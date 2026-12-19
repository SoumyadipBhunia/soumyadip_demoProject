<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class FixDeletedAtDefaultOnEmployees extends Migration
{
    public function up()
    {
        $field = [
            'deleted_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ],
        ];

        $this->forge->modifyColumn('employees', $field);
    }

    public function down()
    {
        $field = [
            'deleted_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ];

        $this->forge->modifyColumn('employees', $field);
    }
}
