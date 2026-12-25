<?php

namespace App\Controllers;

use App\Models\LoginModel;
use Google\Client as GoogleClient;
use Google\Service\Oauth2;
use Config\Services;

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
            'has_password' => true,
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



    private function getGoogleClient(): GoogleClient
    {
        $client = new GoogleClient();
        $client->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope('email');
        $client->addScope('profile');
        return $client;
    }


    public function googleLogin()
    {
        $client = $this->getGoogleClient();
        return redirect()->to($client->createAuthUrl());
    }

    public function googleCallback()
    {
        $code = $this->request->getGet('code');
        if (!$code) {
            return redirect()->to(base_url('login'))->with('msg', 'Google login failed or was cancelled.');
        }


        try {
            $client = $this->getGoogleClient();
            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                return redirect()->to(base_url('login'))->with('msg', 'Google authentication error.');
            }

            $client->setAccessToken($token['access_token']);
            $oauth2 = new Oauth2($client);
            $userInfo = $oauth2->userinfo->get();

            $email = trim((string) $userInfo->email);
            $googleId = (string) $userInfo->id;
            $firstName = (string) ($userInfo->givenName ?? '');
            $lastName = (string) ($userInfo->familyName ?? '');

            $userModel = new LoginModel();
            $user = $userModel->where('email', $email)->first();

            if ($user) {

                if (empty($user['google_id'])) {
                    $userModel->update($user['id'], ['google_id' => $googleId]);
                }
                $userId = $user['id'];
                $fullName = trim(($user['firstname'] ?? $firstName) . ' ' . ($user['lastname'] ?? $lastName));
                $hasPassword = !empty($user['password']);
            } else {

                $userId = $userModel->insert([
                    'firstname' => $firstName,
                    'lastname' => $lastName,
                    'email' => $email,
                    'google_id' => $googleId,
                ]);
                $fullName = trim($firstName . ' ' . $lastName);
                $hasPassword = false;
            }


            session()->set([
                'isLoggedIn' => true,
                'user_id' => $userId,
                'user_email' => $email,
                'user_name' => $fullName,
                'has_password' => $hasPassword,
            ]);

            return redirect()->to(base_url('employee'));

        } catch (\Exception $e) {
            return redirect()->to(base_url('login'))->with('msg', 'Unable to sign in with Google.');
        }

    }


    public function setPassword()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        if (session()->get('has_password')) {
            return redirect()->to(base_url('employee'));
        }

        return view('employee/set_password');
    }

    public function savePassword()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $rules = [
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new LoginModel();
        $userModel->update(session()->get('user_id'), [
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        session()->set('has_password', true);

        return redirect()->to(base_url('employee'))->with('status', 'Password set successfully.');
    }


    //-------------------------------------------------FACEBOOK LOGIN----------------------------------------------------

    public function facebookLogin()
    {
        $state = bin2hex(random_bytes(16));
        session()->set('fb_oauth_state', $state);

        $query = http_build_query([
            'client_id' => env('FACEBOOK_APP_ID'),
            'redirect_uri' => env('FACEBOOK_REDIRECT_URI'),
            'state' => $state,
            'scope' => 'email,public_profile',
            'response_type' => 'code',
        ]);

        $version = env('FACEBOOK_GRAPH_VERSION', 'v21.0');
        return redirect()->to("https://www.facebook.com/{$version}/dialog/oauth?{$query}");
    }

    public function facebookCallback()
    {
        $session = session();
        $state = $this->request()->getGet('state');
        $code = $this->request()->getGet('code');

        if (!$state || !hash_equal((string) $session->get('fb_oauth_state'), (String) $state)) {

            $session->remove('fb_oauth_state');
            return redirect()->to('/login')->with('error', 'Invalid Facebook Login State');

        }
        $session->remove('fb_oauth_state');

        if ($this->request()->getGet('error') || !$code) {
            return redirect()->to('/login')->with('error', 'Unable To Sign-In With Facebook');
        }

        $client = Services::curlrequest();
        $version = env('FACEBOOK_GRAPH_VERSION', 'V12.0');

        $tokenRes = $client->get("https://facebook.com{$version}/oauth/access_token", [
            'query' => [
                'client_id' => env('FACEBOOK_APP_ID'),
                'client_secret' => env('FACEBOOK_APP_SECRET'),
                'redirect_uri' => env('FACEBOOK_REDIRECT_URI'),
                'code' => $code,
            ],
            'http_errors' => false,
        ]);
        $tokenData = json_decode($tokenRes->getBody(), true);
        if (empty($tokenData['access_token'])) {
            return redirect()->to('/login')->with('error', 'Unable to sign in with Facebook.');
        }

        $profileRes = $client->get("https://facebook.com{$version}/me", [
            'query' => [
                'fields' => 'id,name,email',
                'access_token' => $tokenData['access_token'],
            ],
            'http_errors' => false,
        ]);

        $profile = json_decode($profileRes->getBody(), true);
        if (empty($profile['id'])) {
            return redirect()->to('/login')->with('error', 'Unable to sign in with Facebook.');
        }

        $model = new LoginModel();
        $admin = $model->where('facebook_id', $profile['id'])
            ->orWhere('email', $profile['email'] ?? '')
            ->first();

        if (!$admin) {
            $adminId = $model->insert([
                'name' => $profile['name'] ?? 'Facebook User',
                'email' => $profile['email'] ?? null,
                'facebook_id' => $profile['id'],
                'password' => null,
            ]);
            $admin = $model->find($adminId);

        } elseif (empty($admin['facebook_id'])) {
            $model->update($admin['id'], ['facebook_id' => $profile['id']]);
        }

        $session->set([
            'isLoggedIn' => true,
            'user_id' => $admin['id'],
            'user_email' => $admin['email'],
            'user_name' => $admin['name'],
        ]);

        return redirect()->to('/employee');
    }
}