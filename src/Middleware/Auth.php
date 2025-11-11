<?php

namespace App\Middleware;

class Auth
{
    public static function check(): void
    {
        session_start();

        if (!isset($_SESSION['user'])) {
            setFlash('error', 'Debes iniciar sesión para acceder');
            redirect('login.php');
        }
    }

    public static function guest(): void
    {
        session_start();

        if (isset($_SESSION['user'])) {
            redirect('dashboard/index.php');
        }
    }

    public static function checkPermission(string $permission): void
    {
        self::check();

        if (!can($permission)) {
            setFlash('error', 'No tienes permiso para realizar esta acción');
            redirect('dashboard/index.php');
        }
    }

    public static function checkRole(string $role): void
    {
        self::check();

        if (!hasRole($role)) {
            setFlash('error', 'No tienes permiso para acceder a esta sección');
            redirect('dashboard/index.php');
        }
    }
}
