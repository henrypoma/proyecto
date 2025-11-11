<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Middleware\Auth;

session_start();

// Si está autenticado, redirigir al dashboard
if (isAuth()) {
    redirect('dashboard/index.php');
}

// Si no está autenticado, redirigir al login
redirect('login.php');
