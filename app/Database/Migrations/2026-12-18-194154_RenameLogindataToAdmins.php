<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameLogindataToAdmins extends Migration
{
    public function up()
    {
        $this->forge->renameTable('logindata', 'admins');
    }

    public function down()
    {
        $this->forge->renameTable('admins', 'logindata');
    }
}
