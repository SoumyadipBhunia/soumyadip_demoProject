<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedAtToAdmins extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `admins` ADD `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `password`');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `admins` DROP COLUMN `created_at`');
    }
}
