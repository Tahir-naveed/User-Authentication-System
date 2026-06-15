<?php

// Get CSRF token endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../src/autoload.php';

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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::error('Only GET requests are allowed', null, 405);
}

try {
    $token = CSRF::generateToken();
    Response::success('CSRF token generated', ['token' => $token], 200);

} catch (\Exception $e) {
    if (APP_DEBUG) {
        Response::error('Failed to generate CSRF token: ' . $e->getMessage(), null, 500);
    } else {
        Response::error('Failed to generate CSRF token', null, 500);
    }
}

?>
