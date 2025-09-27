<?php

namespace App\Controllers;
use App\Models\UserModel;
use App\Models\RoleModel;

class Admin extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->session = session();

        // Proteksi halaman: hanya admin yang bisa akses
        if(!$this->session->get('logged_in') || $this->session->get('role_id') != 1){
            return redirect()->to('/login')->send();
        }
    }

    // Dashboard admin
    public function index()
    {
        $data['users'] = $this->userModel->getUsersWithRole();
        $data['username'] = $this->session->get('username');
        echo view('layout/header', $data);
        echo view('dashboard/admin', $data);
        echo view('layout/footer');
    }

    // Form tambah user
    public function create()
    {
        $data['roles'] = $this->roleModel->findAll();
        echo view('layout/header');
        echo view('users/create', $data);
        echo view('layout/footer');
    }

    // Simpan user baru
    public function store()
    {
        $password = $this->request->getPost('password');
        $data = [
            'name' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role_id' => $this->request->getPost('role_id'),
            'profile_picture' => 'default.png'
        ];

        $this->userModel->insert($data);
        return redirect()->to('/admin');
    }

    // Form edit user
    public function edit($id)
    {
        $data['user'] = $this->userModel->find($id);
        $data['roles'] = $this->roleModel->findAll();
        echo view('layout/header', $data);
        echo view('users/edit', $data);
        echo view('layout/footer');
    }

    // Update user
    public function update($id)
    {
        $user = $this->userModel->find($id);

        $data = [
            'name' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role_id' => $this->request->getPost('role_id'),
        ];

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if($password){
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

            $file = $this->request->getFile('profile_picture');
            if($file && $file->isValid() && !$file->hasMoved()){

                // Hapus file lama jika bukan default
                if($user['profile_picture'] && $user['profile_picture'] != 'default.png'){
                    $oldFile = ROOTPATH . 'public/uploads/' . $user['profile_picture'];
                    if(file_exists($oldFile)){
                        unlink($oldFile);
                    }
                }

                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/', $newName);
                $data['profile_picture'] = $newName;

                // Update session jika user sedang login
                if($this->session->get('user_id') == $id){
                    $this->session->set('profile_picture', $newName);
                }
            }


        $this->userModel->update($id, $data);
        return redirect()->to('/admin');
    }

    // Hapus user
    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/admin');
    }
}
