<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'role_id', 'profile_picture', 'name', 'username', 'email', 'password'
    ];

    protected $useTimestamps = true;

    // Contoh query untuk ambil user beserta role
    public function getUsersWithRole() {
        return $this->select('users.*, roles.role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->findAll();
    }
}
