<?php

// Admin: Manage users endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

use App\Auth\Session;
use App\Security\RBAC;
use App\Config\Database;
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
    $rbac = new RBAC($userId);

    if (!$rbac->hasPermission('admin.manage_users')) {
        Response::error('Insufficient permissions', null, 403);
    }

    $db = Database::getInstance();
    $page = $_GET['page'] ?? 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;

    $users = $db->fetchAll(
        "SELECT id, email, firstname, lastname, role, account_status, created_at FROM users LIMIT ? OFFSET ?",
        [$limit, $offset]
    );

    $total = $db->fetch("SELECT COUNT(*) as count FROM users");

    Response::success('Users retrieved', [
        'users' => $users,
        'total' => $total['count'],
        'page' => $page,
        'limit' => $limit
    ], 200);

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Failed to retrieve users: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Failed to retrieve users', null, 500);
    }
}

?>
