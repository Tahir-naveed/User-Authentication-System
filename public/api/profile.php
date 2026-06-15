<?php

// Get user profile endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\User;
use App\Auth\Session;
use App\Security\RBAC;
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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::error('Only GET requests are allowed', null, 405);
}

try {
    if (!Session::get('logged_in')) {
        Response::error('Unauthorized', null, 401);
    }

    $userId = Session::get('user_id');
    $user = new User();
    $userData = $user->getUserById($userId);

    if (!$userData) {
        Response::error('User not found', null, 404);
    }

    $rbac = new RBAC($userId);
    $userData['permissions'] = $rbac->getPermissions();
    $userData['role'] = $rbac->getUserRole();

    Response::success('User profile retrieved', $userData, 200);

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Failed to retrieve profile: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Failed to retrieve profile', null, 500);
    }
}

?>
