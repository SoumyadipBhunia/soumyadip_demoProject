<?php
namespace App\Models;
use CodeIgniter\Model;

class EmployeeModel extends Model
{

    protected $table = 'employees';
    protected $primaryKey = 'employee_internal_code';
    protected $useAutoIncrement = false;

    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'employee_internal_code',
        'employee_name',
        'employee_email',
        'employee_phone',
        'employee_designation',
        'employee_salary',
        'employee_access_level',
        'employee_status',
        'created_at',
        'updated_at',
    ];


}

?>