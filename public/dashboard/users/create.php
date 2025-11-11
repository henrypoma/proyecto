<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use App\Middleware\Auth;
use App\Database\Connection;
use App\Models\User;
use App\Models\Role;

session_start();
Auth::checkPermission('users.create');

$db = Connection::getInstance();
$userModel = new User($db);
$roleModel = new Role($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken();

    $name = input('name');
    $email = input('email');
    $password = input('password');
    $roleId = input('role_id');
    $status = input('status');

    // Validaciones
    if (empty($name) || empty($email) || empty($password) || empty($roleId)) {
        setFlash('error', 'Todos los campos son requeridos');
    } elseif (!isValidEmail($email)) {
        setFlash('error', 'El correo electrónico no es válido');
    } elseif (strlen($password) < 6) {
        setFlash('error', 'La contraseña debe tener al menos 6 caracteres');
    } else {
        // Verificar si el email ya existe
        $existingUser = $userModel->findByEmail($email);
        if ($existingUser) {
            setFlash('error', 'El correo electrónico ya está registrado');
        } else {
            $data = [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role_id' => $roleId,
                'status' => $status
            ];

            $userId = $userModel->create($data);

            if ($userId) {
                setFlash('success', 'Usuario creado exitosamente');
                redirect('dashboard/users/index.php');
            } else {
                setFlash('error', 'Error al crear el usuario');
            }
        }
    }
}

$roles = $roleModel->all();

require __DIR__ . '/../../../views/users/create.php';
