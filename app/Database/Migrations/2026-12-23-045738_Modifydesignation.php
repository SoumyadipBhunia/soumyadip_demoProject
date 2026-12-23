<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Modifydesignation extends Migration
{
    public function up()
    {
        $field = [
            'employee_designation' => [

                'type' => 'ENUM',
                'constraint' => [
                    'Php Developer',
                    'Frontend Developer',
                    'Backend Developer',
                    'Full Stack Developer',
                    'Senior Developer',
                    'Developer',
                    'Junior Developer',
                    'Tester',
                    'Management',
                    'Intern',
                    'Team Lead'
                ],
                'default' => 'Developer',
                'null' => false,

            ]

        ];

        $this->forge->modifyColumn('employees', $field);
    }

    public function down()
    {
        //
    }
}
