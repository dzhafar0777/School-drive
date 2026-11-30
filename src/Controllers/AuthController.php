<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ApiResponse;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Repositories\UserRepository;

final class AuthController
{
    public function me(): void
    {
        ApiResponse::success([
            'user' => Auth::user(),
            'csrf_token' => Csrf::token(),
        ]);
    }

    public function login(): void
    {
        Csrf::verify();

        $data = Request::data();
        $identity = trim((string) ($data['identity'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($identity === '' || $password === '') {
            ApiResponse::error('validation_failed', 'Username/email and password are required.', 422);
        }

        $repository = new UserRepository();
        $user = $repository->findByUsernameOrEmail($identity);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            ApiResponse::error('invalid_credentials', 'The supplied credentials are not valid.', 401);
        }

        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $user['id'];

        ApiResponse::success([
            'user' => $repository->findPublicById((int) $user['id']),
            'csrf_token' => Csrf::rotate(),
        ]);
    }

    public function logout(): void
    {
        Auth::requireUser();
        Csrf::verify();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?? '/',
                'domain' => $params['domain'] ?? '',
                'secure' => (bool) ($params['secure'] ?? false),
                'httponly' => (bool) ($params['httponly'] ?? true),
                'samesite' => (string) ($params['samesite'] ?? 'Lax'),
            ]);
        }

        session_destroy();
        ApiResponse::success(['logged_out' => true]);
    }
}
