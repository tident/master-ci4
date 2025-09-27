<?php

namespace App\Controllers;
use App\Models\UserModel;

class Login extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form','url']);
    }

    public function index()
    {
        // Tampilkan halaman login
        echo view('login');
    }

    public function auth()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

            $user = $this->userModel->where('username', $username)->first();

            if($user && password_verify($password, $user['password'])){
                $session_data = [
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role_id' => $user['role_id'],
                    'role_name' => $user['role_id'] == 1 ? 'Admin' : 'User',
                    'profile_picture' => $user['profile_picture'] ?: 'default.png', // pastikan ada
                    'logged_in' => TRUE
                ];
                session()->set($session_data);

                if($user['role_id'] == 1){
                    return redirect()->to('/admin');
                } else {
                    return redirect()->to('/user');
                }
            } else {
                return redirect()->back()->with('error', 'Username atau password salah');
            }

    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
