<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    public static function verify(): void
    {
        $known = (string) ($_SESSION['_csrf'] ?? '');
        $provided = Request::header('X-CSRF-Token');

        if ($provided === '') {
            $provided = (string) ($_POST['_csrf'] ?? '');
        }

        if ($known === '' || $provided === '' || !hash_equals($known, $provided)) {
            ApiResponse::error('csrf_failed', 'Security token is missing or invalid.', 419);
        }
    }

    public static function rotate(): string
    {
        unset($_SESSION['_csrf']);
        return self::token();
    }
}
