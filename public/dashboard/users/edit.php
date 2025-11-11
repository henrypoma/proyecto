<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use App\Middleware\Auth;
use App\Database\Connection;
use App\Models\User;
use App\Models\Role;

session_start();
Auth::checkPermission('users.edit');

$db = Connection::getInstance();
$userModel = new User($db);
$roleModel = new Role($db);

$userId = input('id');

if (!$userId) {
    setFlash('error', 'ID de usuario no válido');
    redirect('dashboard/users/index.php');
}

$user = $userModel->findById($userId);

if (!$user) {
    setFlash('error', 'Usuario no encontrado');
    redirect('dashboard/users/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken();

    $name = input('name');
    $email = input('email');
    $password = input('password');
    $roleId = input('role_id');
    $status = input('status');

    // Validaciones
    if (empty($name) || empty($email) || empty($roleId)) {
        setFlash('error', 'Todos los campos son requeridos (excepto contraseña)');
    } elseif (!isValidEmail($email)) {
        setFlash('error', 'El correo electrónico no es válido');
    } elseif (!empty($password) && strlen($password) < 6) {
        setFlash('error', 'La contraseña debe tener al menos 6 caracteres');
    } else {
        // Verificar si el email ya existe en otro usuario
        $existingUser = $userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $userId) {
            setFlash('error', 'El correo electrónico ya está registrado');
        } else {
            $data = [
                'name' => $name,
                'email' => $email,
                'role_id' => $roleId,
                'status' => $status
            ];

            if (!empty($password)) {
                $data['password'] = $password;
            }

            $updated = $userModel->update($userId, $data);

            if ($updated) {
                setFlash('success', 'Usuario actualizado exitosamente');

                // Si el usuario editó su propio perfil, actualizar la sesión
                if ($userId == user()['id']) {
                    $_SESSION['user']['name'] = $name;
                    $_SESSION['user']['email'] = $email;
                }

                redirect('dashboard/users/index.php');
            } else {
                setFlash('error', 'Error al actualizar el usuario');
            }
        }
    }
}

$roles = $roleModel->all();

require __DIR__ . '/../../../views/users/edit.php';
