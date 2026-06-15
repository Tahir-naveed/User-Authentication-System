<?php

// Verify OTP endpoint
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
    // Check if MFA is required
    if (!Session::has('mfa_required') || !Session::get('mfa_required')) {
        Response::error('MFA verification not required', null, 400);
    }

    $userId = Session::get('mfa_user_id');
    $otp = Input::sanitizeString($_POST['otp'] ?? '');

    if (!$otp || !$userId) {
        Response::error('OTP and user ID are required', null, 400);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    $user = new User();
    $result = $user->verifyOTP($userId, $otp);

    if ($result['success']) {
        $userData = $user->getUserById($userId);

        // Set session
        Session::set('user_id', $userData['id']);
        Session::set('user_email', $userData['email']);
        Session::set('user_role', $userData['role']);
        Session::set('logged_in', true);
        Session::set('mfa_verified', true);

        // Clear MFA session
        Session::unset('mfa_required');
        Session::unset('mfa_user_id');

        Session::regenerate();

        Response::success('Login successful', $userData, 200);
    } else {
        Response::error($result['message'], null, 401);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('OTP verification failed: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('OTP verification failed', null, 500);
    }
}

?>
