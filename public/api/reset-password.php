<?php

// Reset password endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\User;
use App\Auth\Session;
use App\Security\CSRF;
use App\Security\Input;
use App\Utils\Response;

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
    $token = Input::sanitizeString($_POST['token'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!$token || !$newPassword) {
        Response::error('Token and password are required', null, 400);
    }

    if ($newPassword !== $confirmPassword) {
        Response::error('Passwords do not match', null, 400);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    // Validate password strength
    if (!Input::validatePasswordStrength($newPassword)) {
        Response::error('Password must contain uppercase, lowercase, numbers and special characters', null, 400);
    }

    $user = new User();
    $result = $user->completePasswordReset($token, $newPassword);

    if ($result['success']) {
        Response::success($result['message'], null, 200);
    } else {
        Response::error($result['message'], null, 400);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Password reset failed: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Password reset failed', null, 500);
    }
}

?>
