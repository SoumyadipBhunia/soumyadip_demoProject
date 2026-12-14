<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Logindata extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'firstname' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false
            ],

            'lastname' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false
            ],

            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
                'unique' => true,

            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false

            ],

        ]);

        $this->forge->addPrimaryKey('email');
        $this->forge->createTable('logindata');
    }

    public function down()
    {
        $this->forge->createTable('logindata');
    }
}
