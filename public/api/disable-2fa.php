<?php

// Disable 2FA endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\User;
use App\Auth\Session;
use App\Security\CSRF;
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
    if (!Session::get('logged_in')) {
        Response::error('Unauthorized', null, 401);
    }

    // Verify CSRF token
    if (!CSRF::verify()) {
        Response::error('Invalid CSRF token', null, 403);
    }

    $userId = Session::get('user_id');
    $user = new User();
    $result = $user->disableTwoFA($userId);

    if ($result['success']) {
        Response::success($result['message'], null, 200);
    } else {
        Response::error($result['message'], null, 400);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Failed to disable 2FA: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Failed to disable 2FA', null, 500);
    }
}

?>
