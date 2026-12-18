<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmployeeInternalCodeToEmployees extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `employees` ADD `employee_internal_code` VARCHAR(32) NULL AFTER `employee_id`');

        $rows = $this->db->table('employees')->select('employee_id')->get()->getResultArray();
        foreach ($rows as $row) {
            $code = 'emp-' . bin2hex(random_bytes(4));
            $this->db->table('employees')
                ->where('employee_id', $row['employee_id'])
                ->update(['employee_internal_code' => $code]);
        }

        $this->db->query('ALTER TABLE `employees` MODIFY `employee_internal_code` VARCHAR(32) NOT NULL');
        $this->db->query('ALTER TABLE `employees` DROP PRIMARY KEY, ADD PRIMARY KEY (`employee_internal_code`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `employees` DROP PRIMARY KEY, DROP COLUMN `employee_internal_code`');
        $this->db->query('ALTER TABLE `employees` ADD PRIMARY KEY (`employee_id`)');
    }
}
