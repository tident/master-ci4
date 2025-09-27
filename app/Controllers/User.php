<?php

namespace App\Controllers;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();

        // Proteksi halaman: hanya user login
        if(!$this->session->get('logged_in') || $this->session->get('role_id') != 2){
            return redirect()->to('/login')->send();
        }
    }

    // Dashboard user
    public function index()
    {
        $data['user'] = $this->userModel->find($this->session->get('user_id'));
        echo view('layout/header', $data);
        echo view('dashboard/user', $data);
        echo view('layout/footer');
    }

    // Form edit profile
    public function edit()
    {
        $data['user'] = $this->userModel->find($this->session->get('user_id'));
        echo view('layout/header', $data);
        echo view('users/edit_profile', $data);
        echo view('layout/footer');
    }

    // Update profile
    public function update()
    {
        $id = $this->session->get('user_id');
        $user = $this->userModel->find($id);

        $data = [
            'name' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ];

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if($password){
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Upload profile picture jika ada
        $file = $this->request->getFile('profile_picture');
        if($file && $file->isValid() && !$file->hasMoved()){
            $newName = $file->getRandomName();

            if(!is_dir(ROOTPATH . 'public/uploads/')){
                mkdir(ROOTPATH . 'public/uploads/', 0755, true);
            }

            // Hapus file lama jika bukan default
            if($user['profile_picture'] && $user['profile_picture'] != 'default.png'){
                $oldFile = ROOTPATH . 'public/uploads/' . $user['profile_picture'];
                if(file_exists($oldFile)) unlink($oldFile);
            }

            $file->move(ROOTPATH . 'public/uploads/', $newName);
            $data['profile_picture'] = $newName;

            // Update session
            $this->session->set('profile_picture', $newName);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/user')->with('success', 'Profile berhasil diupdate');
    }
}
