<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFacebookIdToAdmins extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admins', [
            'facebook_id' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'email',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admins', 'facebook_id');
    }
}
