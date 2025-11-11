<?php

use Dotenv\Dotenv;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

return [
    'app' => [
        'name' => $_ENV['APP_NAME'] ?? 'Login Dashboard',
        'env' => $_ENV['APP_ENV'] ?? 'development',
        'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    ],
    'database' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => $_ENV['DB_PORT'] ?? 3306,
        'database' => $_ENV['DB_DATABASE'] ?? 'login_dashboard',
        'username' => $_ENV['DB_USERNAME'] ?? 'root',
        'password' => $_ENV['DB_PASSWORD'] ?? '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],
    'session' => [
        'lifetime' => $_ENV['SESSION_LIFETIME'] ?? 7200,
        'name' => $_ENV['SESSION_NAME'] ?? 'app_session',
    ],
    'security' => [
        'hash_algo' => PASSWORD_BCRYPT,
        'hash_cost' => $_ENV['HASH_COST'] ?? 12,
    ],
];
