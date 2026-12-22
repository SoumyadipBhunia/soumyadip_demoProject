<?php

namespace App\Controllers;

use App\Models\LoginModel;

class LoginController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('employee'));
        }

        return view('employee/login');
    }

    public function verify()
    {

        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];


        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->to(base_url('login'))->with('msg', 'Email and password are required.');
        }

        $userModel = new LoginModel();
        $data = $userModel->where('email', $email)->first();

        if (!$data) {
            return redirect()->to(base_url('login'))->with('msg', 'Email does not match.');
        }

        $storedPassword = (string) ($data['password'] ?? '');
        $isValid = password_verify($password, $storedPassword);


        if (!$isValid && password_get_info($storedPassword)['algo'] === null && hash_equals($storedPassword, $password)) {
            $isValid = true;
            $userModel->update($data['id'], [
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        if (!$isValid) {
            return redirect()->to(base_url('login'))->with('msg', 'Password is incorrect.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id' => $data['id'],
            'user_email' => $data['email'],
            'user_name' => trim(($data['firstname'] ?? '') . ' ' . ($data['lastname'] ?? '')),
        ]);

        return redirect()->to(base_url('employee'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('msg', 'Logged out successfully.');
    }

    public function signup()
    {
        return view('employee/signup');
    }

    public function signup_store()
    {


        $rules = [
            'firstname' => 'required|alpha|min_length[1]|max_length[100]',
            'lastname' => 'required|alpha|min_length[1]|max_length[100]',
            'email' => 'required|valid_email|is_unique[admins.email]',
            'phone' => 'required|numeric|min_length[10]|max_length[10]|is_unique[admins.phone]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login = new LoginModel();
        $password = (string) $this->request->getPost('password');

        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => trim((string) $this->request->getPost('email')),
            'phone' => $this->request->getPost('phone'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $login->insert($data);
        return redirect()->to(base_url('login'))->with('msg', 'Signup successful. Please sign in.');
    }
}