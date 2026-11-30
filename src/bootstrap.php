<?php

declare(strict_types=1);

use App\Core\Database;

define('SCHOOL_DRIVE_ROOT', dirname(__DIR__));

date_default_timezone_set('Asia/Dushanbe');

$autoload = SCHOOL_DRIVE_ROOT . '/vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $relative = substr($class, strlen($prefix));
        $file = SCHOOL_DRIVE_ROOT . '/src/' . str_replace('\\', '/', $relative) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    });
}

$configFile = SCHOOL_DRIVE_ROOT . '/config/app.php';
if (!is_file($configFile)) {
    $configFile = SCHOOL_DRIVE_ROOT . '/config/app.example.php';
}

$config = is_file($configFile) ? require $configFile : [];
if (!is_array($config)) {
    throw new RuntimeException('Application config must return an array.');
}

$GLOBALS['school_drive_config'] = $config;

$security = $config['security'] ?? [];
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name((string) ($security['session_name'] ?? 'SCHOOLDRIVESESSID'));

    session_set_cookie_params([
        'lifetime' => (int) ($security['session_lifetime'] ?? 0),
        'path' => '/',
        'secure' => (bool) ($security['session_secure'] ?? false),
        'httponly' => true,
        'samesite' => (string) ($security['session_samesite'] ?? 'Lax'),
    ]);

    session_start();
}

if (isset($config['db']) && is_array($config['db'])) {
    Database::configure($config['db']);
}
