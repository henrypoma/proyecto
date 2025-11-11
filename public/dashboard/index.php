<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Middleware\Auth;
use App\Database\Connection;
use App\Models\User;
use App\Models\Role;

session_start();
Auth::check();

$db = Connection::getInstance();
$userModel = new User($db);
$roleModel = new Role($db);

// Obtener estadísticas
$totalUsers = $userModel->count();

$adminRole = $roleModel->findByName('admin');
$managerRole = $roleModel->findByName('manager');
$userRole = $roleModel->findByName('user');

$adminCount = $adminRole ? $userModel->countByRole($adminRole['id']) : 0;
$managerCount = $managerRole ? $userModel->countByRole($managerRole['id']) : 0;
$userCount = $userRole ? $userModel->countByRole($userRole['id']) : 0;

require __DIR__ . '/../../views/dashboard/index.php';
