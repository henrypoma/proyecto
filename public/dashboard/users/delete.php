<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use App\Middleware\Auth;
use App\Database\Connection;
use App\Models\User;

session_start();
Auth::checkPermission('users.delete');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard/users/index.php');
}

validateCsrfToken();

$userId = input('id');

if (!$userId) {
    setFlash('error', 'ID de usuario no válido');
    redirect('dashboard/users/index.php');
}

// No permitir que un usuario se elimine a sí mismo
if ($userId == user()['id']) {
    setFlash('error', 'No puedes eliminar tu propio usuario');
    redirect('dashboard/users/index.php');
}

$db = Connection::getInstance();
$userModel = new User($db);

$user = $userModel->findById($userId);

if (!$user) {
    setFlash('error', 'Usuario no encontrado');
    redirect('dashboard/users/index.php');
}

$deleted = $userModel->delete($userId);

if ($deleted) {
    setFlash('success', 'Usuario eliminado exitosamente');
} else {
    setFlash('error', 'Error al eliminar el usuario');
}

redirect('dashboard/users/index.php');
