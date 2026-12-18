<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeLogindataPrimaryKeyToId extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `logindata` DROP PRIMARY KEY');
        $this->db->query('ALTER TABLE `logindata` MODIFY `email` VARCHAR(100) NOT NULL');
        $this->db->query('ALTER TABLE `logindata` ADD UNIQUE KEY `email` (`email`)');
        $this->db->query('ALTER TABLE `logindata` ADD `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `logindata` DROP PRIMARY KEY, DROP COLUMN `id`');
        $this->db->query('ALTER TABLE `logindata` DROP INDEX `email`');
        $this->db->query('ALTER TABLE `logindata` ADD PRIMARY KEY (`email`)');
    }
}
