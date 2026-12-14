<?php

namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Debug\Toolbar\Collectors\Views;


class LoginController extends baseController
{


    public function login()
    {

        return view('employee/login');
    }

    public function verify()
    {

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new LoginModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {

            return redirect()->to(base_url('login'))->with('error', 'Email does not exist.');
        }

        if (!password_verify($password, $user['password'])) {

            return redirect()->to(base_url('login'))->with('error', 'Incorrect password.');
        } else {
            return redirect()->to(base_url('employee'));
        }


    }

    public function signup()
    {

        return view('employee/signup');
    }

    public function signup_store()
    {
        $login = new LoginModel();
        $data = [

            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'),


        ];

        $login->insert($data);
        return redirect()->to(base_url('login'))->with('status', 'Signup successfull');


    }



}

?>