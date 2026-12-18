<?php
namespace App\Models;
use CodeIgniter\Model;

class EmployeeModel extends Model
{

    protected $table = 'employees';
    protected $primaryKey = 'employee_id';
    protected $allowedFields = [
        'employee_name',
        'employee_email',
        'employee_phone',
        'employee_designation',
        'employee_salary',
        'employee_access_level',
        'employee_status',
        'created_at',
    ];


}

?>