<?php

namespace App\Controllers;

use App\Database\Connection;
use App\Models\User;
use PDO;

class AuthController
{
    private PDO $db;
    private User $userModel;

    public function __construct()
    {
        $this->db = Connection::getInstance();
        $this->userModel = new User($this->db);
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        if ($user['status'] !== 'active') {
            return false;
        }

        // Obtener permisos del usuario
        $permissions = $this->userModel->getPermissions($user['id']);

        // Actualizar último login
        $this->userModel->updateLastLogin($user['id']);

        // Guardar usuario en sesión
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'role_id' => $user['role_id'],
            'permissions' => $permissions
        ];

        return true;
    }

    public function logout(): void
    {
        session_destroy();
    }

    public function register(array $data): bool
    {
        // Verificar si el email ya existe
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser) {
            return false;
        }

        // Crear usuario con rol 'user' por defecto
        $roleModel = new \App\Models\Role($this->db);
        $userRole = $roleModel->findByName('user');

        if (!$userRole) {
            return false;
        }

        $data['role_id'] = $userRole['id'];
        $data['status'] = 'active';

        $userId = $this->userModel->create($data);

        return $userId > 0;
    }
}
