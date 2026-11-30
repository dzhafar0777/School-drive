<?php

declare(strict_types=1);

/**
 * School Drive configuration template.
 *
 * 1. Copy this file to config/config.php.
 * 2. Set DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS in the hosting
 *    environment, or replace the empty placeholders in the private copy.
 * 3. Never commit config/config.php.
 */

$env = static function (string $key, mixed $default = null): mixed {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
};

$environment = strtolower((string) $env('APP_ENV', 'production'));
if (!in_array($environment, ['production', 'development', 'testing'], true)) {
    $environment = 'production';
}

$debug = filter_var($env('APP_DEBUG', '0'), FILTER_VALIDATE_BOOLEAN);
if ($environment === 'production') {
    $debug = false;
}

$basePath = trim((string) $env('APP_BASE_PATH', ''));
$basePath = $basePath === '' ? '' : '/' . trim($basePath, '/');

$root = dirname(__DIR__);

return [
    'app' => [
        'name' => 'School Drive',
        'env' => $environment,
        'debug' => $debug,
        'base_path' => $basePath,
        'timezone' => 'Asia/Dushanbe',
        'locale' => 'tg',
        'url' => rtrim((string) $env('APP_URL', ''), '/'),
    ],

    'db' => [
        'driver' => 'mysql',
        'host' => (string) $env('DB_HOST', 'YOUR_DATABASE_HOST'),
        'port' => (int) $env('DB_PORT', 3306),
        'database' => (string) $env('DB_NAME', 'school_drive'),
        'user' => (string) $env('DB_USER', 'YOUR_DATABASE_USER'),
        'pass' => (string) $env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],

    'security' => [
        'session_name' => 'SCHOOLDRIVESESSID',
        'session_lifetime' => 0,
        'session_secure' => filter_var(
            $env('SESSION_SECURE', '1'),
            FILTER_VALIDATE_BOOLEAN
        ),
        'session_httponly' => true,
        'session_samesite' => 'Lax',
        'csrf_bytes' => 32,
    ],

    'uploads' => [
        // Store uploads outside the public web root.
        'directory' => $root . '/storage/private',
        'max_file_size' => 10 * 1024 * 1024,
        'allowed_extensions' => ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'jpg', 'jpeg', 'png'],
        'allowed_mime_types' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain',
            'image/jpeg',
            'image/png',
        ],
    ],

    'paths' => [
        'root' => $root,
        'storage' => $root . '/storage',
        'private_storage' => $root . '/storage/private',
        'logs' => $root . '/storage/logs',
    ],
];
