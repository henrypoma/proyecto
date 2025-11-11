<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;

session_start();

$authController = new AuthController();
$authController->logout();

redirect('login.php');
