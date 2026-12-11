<?php
namespace App\Models;
use CodeIgniter\Model;

class EmployeeModel extends Model
{

    protected $table = 'employeedata';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'designation',
        'salary',
        'access_level',
        'status',
        'created_at',
    ];


}

?>