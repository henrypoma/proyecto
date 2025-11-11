<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use App\Middleware\Auth;
use App\Database\Connection;
use App\Models\User;

session_start();
Auth::checkPermission('users.view');

$db = Connection::getInstance();
$userModel = new User($db);

$users = $userModel->all();

require __DIR__ . '/../../../views/users/index.php';
