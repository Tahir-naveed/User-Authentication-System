<?php

// Request password reset endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\User;
use App\Auth\Session;
use App\Security\CSRF;
use App\Security\Input;
use App\Utils\Response;
use App\Mail\Mailer;

// CORS headers
header('Access-Control-Allow-Origin: ' . (in_array($_SERVER['HTTP_ORIGIN'] ?? '', ALLOWED_ORIGINS) ? $_SERVER['HTTP_ORIGIN'] : APP_URL));
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

Session::start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('Only POST requests are allowed', null, 405);
}

try {
    $email = Input::sanitizeEmail($_POST['email'] ?? '');

    if (!$email) {
        Response::error('Email is required', null, 400);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    $user = new User();
    $result = $user->requestPasswordReset($email);

    // Don't reveal if email exists (security best practice)
    Response::success($result['message'], null, 200);

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Password reset request failed: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Password reset request failed', null, 500);
    }
}

?>
