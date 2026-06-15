<?php

// Register endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';

// Load autoloader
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
    $password = $_POST['password'] ?? '';
    $firstname = Input::sanitizeString($_POST['firstname'] ?? '');
    $lastname = Input::sanitizeString($_POST['lastname'] ?? '');

    if (!$email || !$password || !$firstname || !$lastname) {
        Response::error('All fields are required', null, 400);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    // Validate password strength
    if (!Input::validatePasswordStrength($password)) {
        Response::error('Password must contain uppercase, lowercase, numbers and special characters', null, 400);
    }

    $user = new User();
    $result = $user->register($email, $password, $firstname, $lastname);

    if ($result['success']) {
        // Send welcome email
        $mailer = new Mailer();
        $mailer->sendWelcomeEmail($email, $firstname);

        Response::success($result['message'], ['userId' => $result['userId']], 201);
    } else {
        Response::error($result['message'], null, 400);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Registration failed: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Registration failed', null, 500);
    }
}

?>
