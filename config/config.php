<?php

/**
 * Application Configuration
 */

// Database Configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_PORT', $_ENV['DB_PORT'] ?? '3306');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'auth_system');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? '');

// Application Configuration
define('APP_NAME', 'Secure Auth System');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_DEBUG', $_ENV['APP_DEBUG'] ?? true);
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost');

// Security Configuration
define('SESSION_NAME', 'AUTH_SESSION');
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_PEPPER', $_ENV['PASSWORD_PEPPER'] ?? 'default_pepper_change_me');
define('JWT_SECRET', $_ENV['JWT_SECRET'] ?? 'your_jwt_secret_key');

// Email Configuration
define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? 'smtp.mailtrap.io');
define('MAIL_PORT', $_ENV['MAIL_PORT'] ?? '465');
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM', $_ENV['MAIL_FROM'] ?? 'noreply@authsystem.com');
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? 'Auth System');

// MFA Configuration
define('OTP_LENGTH', 6);
define('OTP_EXPIRY', 300); // 5 minutes
define('MAX_OTP_ATTEMPTS', 3);

// CORS Configuration
define('ALLOWED_ORIGINS', ['http://localhost', 'http://localhost:3000']);

?>
