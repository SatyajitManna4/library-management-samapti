<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('login'); 
    }

    public function login()
    {
        $userModel = new UserModel();
        $email    = $this->request->getPost('user_email');
        $password = $this->request->getPost('password');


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
        

        return redirect()->to('/')->with('success', 'Account created! Please sign in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logged out successfully.');
    }
}




