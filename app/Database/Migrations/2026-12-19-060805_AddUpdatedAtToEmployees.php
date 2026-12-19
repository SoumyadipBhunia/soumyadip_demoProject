<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToEmployees extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `employees` ADD `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `employees` DROP COLUMN `updated_at`');
    }
}
