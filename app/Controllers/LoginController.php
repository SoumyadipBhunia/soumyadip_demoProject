<?php

namespace App\Controllers;

use App\Models\LoginModel;

class LoginController extends BaseController
{
    public function login()
    {
        return view('employee/login');
    }

    public function verify()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->to(base_url('login'))->with('msg', 'Email and password are required.');
        }

        $userModel = new LoginModel();
        $data = $userModel->where('email', $email)->first();

        if (! $data) {
            return redirect()->to(base_url('login'))->with('msg', 'Email does not match.');
        }

        $storedPassword = (string) ($data['password'] ?? '');
        $isValid = password_verify($password, $storedPassword);

        // Support existing plaintext passwords in logindata and upgrade them to a hash on login.
        if (! $isValid && password_get_info($storedPassword)['algo'] === null && hash_equals($storedPassword, $password)) {
            $isValid = true;
            $userModel->update($data['email'], [
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        if (! $isValid) {
            return redirect()->to(base_url('login'))->with('msg', 'Password is incorrect.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_email' => $data['email'],
            'user_name'  => trim(($data['firstname'] ?? '') . ' ' . ($data['lastname'] ?? '')),
        ]);

        return redirect()->to(base_url('employee'));
    }

    public function signup()
    {
        return view('employee/signup');
    }

    public function signup_store()
    {
        $login = new LoginModel();
        $password = (string) $this->request->getPost('password');

        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname'  => $this->request->getPost('lastname'),
            'email'     => trim((string) $this->request->getPost('email')),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash($password, PASSWORD_DEFAULT),
        ];

        $login->insert($data);
        return redirect()->to(base_url('login'))->with('msg', 'Signup successful. Please sign in.');
    }
}