<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Middleware\Auth;

session_start();
Auth::guest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken();

    $name = input('name');
    $email = input('email');
    $password = input('password');
    $passwordConfirm = input('password_confirm');

    // Validaciones
    if (empty($name) || empty($email) || empty($password)) {
        setFlash('error', 'Todos los campos son requeridos');
    } elseif (!isValidEmail($email)) {
        setFlash('error', 'El correo electrónico no es válido');
    } elseif (strlen($password) < 6) {
        setFlash('error', 'La contraseña debe tener al menos 6 caracteres');
    } elseif ($password !== $passwordConfirm) {
        setFlash('error', 'Las contraseñas no coinciden');
    } else {
        $authController = new AuthController();

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $password
        ];

        if ($authController->register($data)) {
            setFlash('success', 'Registro exitoso. Ahora puedes iniciar sesión');
            redirect('login.php');
        } else {
            setFlash('error', 'El correo electrónico ya está registrado');
        }
    }
}

require __DIR__ . '/../views/auth/register.php';
