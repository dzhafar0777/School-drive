<?php

declare(strict_types=1);

use App\Core\ApiResponse;
use App\Core\Request;

require dirname(__DIR__, 2) . '/src/bootstrap.php';

try {
    $router = require dirname(__DIR__, 2) . '/routes/api.php';
    $router->dispatch(Request::method(), Request::path());
} catch (Throwable $exception) {
    error_log('School Drive API error: ' . $exception->getMessage());
    ApiResponse::error('internal_error', 'An internal error occurred.', 500);
}
