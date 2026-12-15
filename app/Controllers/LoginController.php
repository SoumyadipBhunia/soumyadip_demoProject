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
        $data = $userModel->where('email', $email)->first();

        if ($data) {
            if (password_verify($password, $data['password'])) {

                return redirect()->to('employee');
            } else {

                // return redirect()->back()->with('msg', 'Password is incorrect.');

                return redirect()->to('login');

            }


        } else {

            // return redirect()->back()->with('msg', 'Email does not match.');
            return redirect()->to('login');


        }
        // return redirect()->back();
        return redirect()->to('employee');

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