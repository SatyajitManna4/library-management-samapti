<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use Config\Services;

class AuthController extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function login()
    {
        $userModel = new UserModel();
        $email     = $this->request->getPost('user_email');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('user_email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'user_email' => $user['user_email'],
                'user_role'  => $user['user_role'],
                'isLoggedIn' => true,
            ]);

            if ($user['user_role'] === 'librarian') {
                return redirect()->to('/librarian/dashboard');
            }

            if ($user['user_role'] === 'reader') {
                return redirect()->to('/user/dashboard');
            }
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

        private function getRedirectUri(): string
    {
        return trim((string) env('GOOGLE_REDIRECT_URI')) ?: base_url('auth/google-callback');
    }

    public function googleLogin()
    {
        $state = bin2hex(random_bytes(16));
        session()->set('oauth_state', $state);

        $params = http_build_query([
            'client_id'     => trim((string) env('GOOGLE_CLIENT_ID')),
            'redirect_uri'  => $this->getRedirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        $dot     = chr(46);
        $authUrl = 'https://accounts' . $dot . 'google' . $dot . 'com/o/oauth2/v2/auth?' . $params;

        return redirect()->to($authUrl);
    }

    public function googleCallback()
    {
        $code  = $this->request->getGet('code');
        $state = $this->request->getGet('state');

        if (! $code || ! $state || $state !== session()->get('oauth_state')) {
            return redirect()->to('/login')->with('error', 'Google authorization failed.');
        }
        session()->remove('oauth_state');

        $client = Services::curlrequest();
        $dot    = chr(46);

        $tokenUrl      = 'https://oauth2' . $dot . 'googleapis' . $dot . 'com/token';
        $tokenResponse = $client->post($tokenUrl, [
            'http_errors' => false,
            'verify'      => false,
            'form_params' => [
                'code'          => $code,
                'client_id'     => trim((string) env('GOOGLE_CLIENT_ID')),
                'client_secret' => trim((string) env('GOOGLE_CLIENT_SECRET')),
                'redirect_uri'  => $this->getRedirectUri(),
                'grant_type'    => 'authorization_code',
            ],
        ]);

        $tokenData = json_decode($tokenResponse->getBody(), true);

        if (empty($tokenData['access_token'])) {
            return redirect()->to('/login')->with('error', 'Failed to fetch access token.');
        }

        $userInfoUrl  = 'https://www' . $dot . 'googleapis' . $dot . 'com/oauth2/v3/userinfo';
        $userResponse = $client->get($userInfoUrl, [
            'http_errors' => false,
            'verify'      => false,
            'headers'     => [
                'Authorization' => 'Bearer ' . $tokenData['access_token'],
            ],
        ]);

        $googleUser = json_decode($userResponse->getBody(), true);

        if (empty($googleUser['email'])) {
            return redirect()->to('/login')->with('error', 'Could not retrieve Google account info.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('user_email', $googleUser['email'])->first();

        if (! $user) {
            $role = 'reader';

            $cleanName = trim(preg_replace('/[^a-zA-Z\s]/', '', $googleUser['name'] ?? ''));
            if (strlen($cleanName) < 2) {
                $cleanName = 'Google User';
            }

            $userId = $userModel->insert([
                'username'   => $cleanName,
                'user_email' => $googleUser['email'],
                'password'   => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                'user_role'  => $role,
            ]);

            if (! $userId) {
                return redirect()->to('/login')->with('error', 'Could not create user account.');
            }

            $username = $cleanName;
        } else {
            $userId   = $user['id'];
            $username = $user['username'];
            $role     = $user['user_role'];
        }

        session()->set([
            'user_id'    => $userId,
            'username'   => $username,
            'user_email' => $googleUser['email'],
            'user_role'  => $role,
            'isLoggedIn' => true,
        ]);

        if ($role === 'librarian') {
            return redirect()->to('/librarian/dashboard');
        }

        return redirect()->to('/user/dashboard');
    }

    private function getFacebookRedirectUri(): string
    {
        return trim((string) env('FACEBOOK_REDIRECT_URI')) ?: base_url('auth/facebook-callback');
    }

    public function facebookLogin()
    {
        $state = bin2hex(random_bytes(16));
        session()->set('fb_oauth_state', $state);

        $params = http_build_query([
            'client_id'     => trim((string) env('FACEBOOK_APP_ID')),
            'redirect_uri'  => $this->getFacebookRedirectUri(),
            'response_type' => 'code',
            'scope'         => 'email,public_profile',
            'state'         => $state,
            'prompt'        =>'select_account'
        ]);

        $dot     = chr(46);
        $authUrl = 'https://www' . $dot . 'facebook' . $dot . 'com/v19.0/dialog/oauth?' . $params;

        return redirect()->to($authUrl);
    }

    public function facebookCallback()
    {
        $code  = $this->request->getGet('code');
        $state = $this->request->getGet('state');

        if (! $code || ! $state || $state !== session()->get('fb_oauth_state')) {
            return redirect()->to('/login')->with('error', 'Facebook authorization failed.');
        }
        session()->remove('fb_oauth_state');

        $client = Services::curlrequest();
        $dot    = chr(46);

        $tokenParams = http_build_query([
            'client_id'     => trim((string) env('FACEBOOK_APP_ID')),
            'client_secret' => trim((string) env('FACEBOOK_APP_SECRET')),
            'redirect_uri'  => $this->getFacebookRedirectUri(),
            'code'          => $code,
        ]);

        $tokenUrl      = 'https://graph' . $dot . 'facebook' . $dot . 'com/v19.0/oauth/access_token?' . $tokenParams;
        $tokenResponse = $client->get($tokenUrl, [
            'http_errors' => false,
            'verify'      => false,
        ]);

        $tokenData = json_decode($tokenResponse->getBody(), true);

        if (empty($tokenData['access_token'])) {
            return redirect()->to('/login')->with('error', 'Failed to fetch Facebook access token.');
        }

        $userParams = http_build_query([
            'fields'       => 'id,name,email',
            'access_token' => $tokenData['access_token'],
        ]);

        $userInfoUrl  = 'https://graph' . $dot . 'facebook' . $dot . 'com/v19.0/me?' . $userParams;
        $userResponse = $client->get($userInfoUrl, [
            'http_errors' => false,
            'verify'      => false,
        ]);

        $fbUser = json_decode($userResponse->getBody(), true);

        if (empty($fbUser['email'])) {
            return redirect()->to('/login')->with('error', 'Could not retrieve Facebook email. Make sure your Facebook account has a verified email.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('user_email', $fbUser['email'])->first();

        if (! $user) {
            $role = 'reader';

            $cleanName = trim(preg_replace('/[^a-zA-Z\s]/', '', $fbUser['name'] ?? ''));
            if (strlen($cleanName) < 2) {
                $cleanName = 'Facebook User';
            }

            $userId = $userModel->insert([
                'username'   => $cleanName,
                'user_email' => $fbUser['email'],
                'password'   => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                'user_role'  => $role,
            ]);

            if (! $userId) {
                return redirect()->to('/login')->with('error', 'Could not create user account.');
            }

            $username = $cleanName;
        } else {
            $userId   = $user['id'];
            $username = $user['username'];
            $role     = $user['user_ro le'];
        }

        session()->set([
            'user_id'    => $userId,
            'username'   => $username,
            'user_email' => $fbUser['email'],
            'user_role'  => $role,
            'isLoggedIn' => true,
        ]);

        if ($role === 'librarian') {
            return redirect()->to('/librarian/dashboard');
        }

        return redirect()->to('/user/dashboard');
    }

    public function registerView()
    {
        return view('register');
    }

    public function register()
    {
        $rules = [
            'username'   => 'required|min_length[3]|max_length[100]',
            'user_email' => 'required|valid_email|is_unique[users.user_email]',
            'password'   => 'required|min_length[8]',
            'user_role'  => 'required|in_list[reader,librarian]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'username'   => $this->request->getPost('username'),
            'user_email' => $this->request->getPost('user_email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'user_role'  => $this->request->getPost('user_role'),
        ]);

        return redirect()->to('/login')->with('success', 'Account created! Please sign in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
