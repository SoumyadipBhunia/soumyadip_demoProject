<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Employee extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unique' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false

            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'unique' => true,
                'null' => false

            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => false

            ],
            'designation' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'salary' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
            ],
            'access_level' => [
                'type' => 'ENUM',
                'constraint' => ['ADMIN', 'MANAGER', 'EMPLOYEE'],
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),

            ],

        ]);



        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('employeedata');

    }

    public function down()
    {
        $this->forge->createTable('employeedata');
    }
}
