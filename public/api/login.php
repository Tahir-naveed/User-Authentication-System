<?php

// Login endpoint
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

// Check session timeout
if (Session::isExpired()) {
    Response::error('Session expired', null, 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('Only POST requests are allowed', null, 405);
}

try {
    $email = Input::sanitizeEmail($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        Response::error('Email and password are required', null, 400);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    $user = new User();
    $result = $user->login($email, $password);

    if ($result['success']) {
        if ($result['mfa_required'] ?? false) {
            // Store MFA session
            Session::set('mfa_user_id', $result['userId']);
            Session::set('mfa_required', true);

            // Send OTP email
            $mailer = new Mailer();
            $userData = $user->getUserById($result['userId']);
            $mailer->sendOTPEmail($email, $result['otp'], $userData['firstname']);

            Response::success('OTP sent to email. Please verify to complete login', 
                ['mfa_required' => true], 200);
        } else {
            // Set session
            Session::set('user_id', $result['user']['id']);
            Session::set('user_email', $result['user']['email']);
            Session::set('user_role', $result['user']['role']);
            Session::set('logged_in', true);
            Session::regenerate();

            Response::success($result['message'], $result['user'], 200);
        }
    } else {
        Response::error($result['message'], null, 401);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Login failed: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Login failed', null, 500);
    }
}

?>
