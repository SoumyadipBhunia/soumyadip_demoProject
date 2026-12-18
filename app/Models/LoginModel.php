<?php

namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model
{

    protected $table = 'admins';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'password',
        'created_at',
    ];

}

?>