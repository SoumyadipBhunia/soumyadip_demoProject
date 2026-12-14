<?php

namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model
{

    protected $table = 'logindata';
    protected $primaryKey = 'email';
    protected $allowedFields = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'password',
    ];

}

?>