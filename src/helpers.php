<?php

/**
 * Función helper para escapar salida HTML
 */
function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Función helper para generar URL
 */
function url($path = '')
{
    $config = require __DIR__ . '/../config/config.php';
    $baseUrl = rtrim($config['app']['url'], '/');
    return $baseUrl . '/' . ltrim($path, '/');
}

/**
 * Función helper para redirigir
 */
function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Función helper para obtener valor de configuración
 */
function config($key, $default = null)
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/config.php';
    }

    $keys = explode('.', $key);
    $value = $config;

    foreach ($keys as $k) {
        if (!isset($value[$k])) {
            return $default;
        }
        $value = $value[$k];
    }

    return $value;
}

/**
 * Función helper para obtener sesión
 */
function session($key = null, $default = null)
{
    if ($key === null) {
        return $_SESSION ?? [];
    }

    return $_SESSION[$key] ?? $default;
}

/**
 * Función helper para establecer sesión
 */
function setSession($key, $value)
{
    $_SESSION[$key] = $value;
}

/**
 * Función helper para eliminar sesión
 */
function unsetSession($key)
{
    unset($_SESSION[$key]);
}

/**
 * Función helper para obtener flash message
 */
function flash($key = null)
{
    if ($key === null) {
        return $_SESSION['_flash'] ?? [];
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return $value;
}

/**
 * Función helper para establecer flash message
 */
function setFlash($key, $value)
{
    $_SESSION['_flash'][$key] = $value;
}

/**
 * Función helper para verificar si usuario está autenticado
 */
function auth()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Función helper para verificar si usuario está autenticado
 */
function isAuth()
{
    return isset($_SESSION['user']);
}

/**
 * Función helper para obtener usuario actual
 */
function user()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Función helper para verificar permisos
 */
function can($permission)
{
    $user = user();
    if (!$user) {
        return false;
    }

    return in_array($permission, $user['permissions'] ?? []);
}

/**
 * Función helper para verificar rol
 */
function hasRole($role)
{
    $user = user();
    if (!$user) {
        return false;
    }

    return $user['role'] === $role;
}

/**
 * Función helper para dump and die
 */
function dd(...$vars)
{
    foreach ($vars as $var) {
        dump($var);
    }
    die();
}

/**
 * Función helper para obtener el path de la vista
 */
function view($view, $data = [])
{
    extract($data);
    $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';

    if (!file_exists($viewPath)) {
        die("Vista no encontrada: {$viewPath}");
    }

    require $viewPath;
}

/**
 * Función helper para validar CSRF token
 */
function validateCsrfToken()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (!hash_equals($sessionToken, $token)) {
            die('Token CSRF inválido');
        }
    }
}

/**
 * Función helper para generar CSRF token
 */
function csrfToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Función helper para obtener input del request
 */
function input($key, $default = null)
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

/**
 * Función helper para validar email
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
