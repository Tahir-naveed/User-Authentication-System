<?php

// Admin: Manage user roles endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\Session;
use App\Security\RBAC;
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
    $rbac = new RBAC($userId);

    if (!$rbac->hasPermission('admin.manage_users')) {
        Response::error('Insufficient permissions', null, 403);
    }

    $targetUserId = $_POST['user_id'] ?? null;
    $newRole = $_POST['role'] ?? null;

    if (!$targetUserId || !$newRole) {
        Response::error('User ID and role are required', null, 400);
    }

    $result = $rbac->changeUserRole($targetUserId, $newRole);

    if ($result['success']) {
        Response::success($result['message'], null, 200);
    } else {
        Response::error($result['message'], null, 400);
    }

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Failed to update user role: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Failed to update user role', null, 500);
    }
}

?>
