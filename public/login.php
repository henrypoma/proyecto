<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Middleware\Auth;

session_start();
Auth::guest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken();

    $email = input('email');
    $password = input('password');

    $authController = new AuthController();

    if ($authController->login($email, $password)) {
        setFlash('success', '¡Bienvenido!');
        redirect('dashboard/index.php');
    } else {
        setFlash('error', 'Credenciales incorrectas');
    }
}

require __DIR__ . '/../views/auth/login.php';
