<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameEmployeeTableAndColumns extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('employeedata') && ! $this->db->tableExists('employees')) {
            $this->forge->renameTable('employeedata', 'employees');
        }

        $fields = [
            'id' => [
                'name'           => 'employee_id',
                'type'           => 'INT',
                'auto_increment' => true,
                'null'           => false,
            ],
            'name' => [
                'name'       => 'employee_name',
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'email' => [
                'name'       => 'employee_email',
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            'phone' => [
                'name'       => 'employee_phone',
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'designation' => [
                'name'       => 'employee_designation',
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'salary' => [
                'name'       => 'employee_salary',
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => false,
            ],
            'access_level' => [
                'name'       => 'employee_access_level',
                'type'       => 'ENUM',
                'constraint' => ['ADMIN', 'MANAGER', 'EMPLOYEE'],
                'null'       => false,
            ],
            'status' => [
                'name'       => 'employee_status',
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
                'null'       => false,
            ],
        ];

        if ($this->db->tableExists('employees') && $this->db->fieldExists('id', 'employees')) {
            $this->forge->modifyColumn('employees', $fields);
        }
    }

    public function down()
    {
        $fields = [
            'employee_id' => [
                'name'           => 'id',
                'type'           => 'INT',
                'auto_increment' => true,
                'null'           => false,
            ],
            'employee_name' => [
                'name'       => 'name',
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'employee_email' => [
                'name'       => 'email',
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            'employee_phone' => [
                'name'       => 'phone',
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'employee_designation' => [
                'name'       => 'designation',
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'employee_salary' => [
                'name'       => 'salary',
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => false,
            ],
            'employee_access_level' => [
                'name'       => 'access_level',
                'type'       => 'ENUM',
                'constraint' => ['ADMIN', 'MANAGER', 'EMPLOYEE'],
                'null'       => false,
            ],
            'employee_status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
                'null'       => false,
            ],
        ];

        if ($this->db->tableExists('employees') && $this->db->fieldExists('employee_id', 'employees')) {
            $this->forge->modifyColumn('employees', $fields);
        }

        if ($this->db->tableExists('employees') && ! $this->db->tableExists('employeedata')) {
            $this->forge->renameTable('employees', 'employeedata');
        }
    }
}
