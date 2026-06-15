<?php

namespace App\Security;

class CSRF
{
    private static $tokenLength = 32;

    /**
     * Generate CSRF token
     */
    public static function generateToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(self::$tokenLength));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get CSRF token for HTML forms
     */
    public static function getTokenField($name = 'csrf_token')
    {
        $token = self::generateToken();
        return '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($token) . '">';
    }

    /**
     * Verify CSRF token
     */
    public static function verifyToken($token, $name = 'csrf_token')
    {
        if (empty($token)) {
            return false;
        }

        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Verify from POST/REQUEST
     */
    public static function verify($name = 'csrf_token')
    {
        $token = $_POST[$name] ?? $_REQUEST[$name] ?? '';
        return self::verifyToken($token, $name);
    }

    /**
     * Regenerate token
     */
    public static function regenerateToken()
    {
        unset($_SESSION['csrf_token']);
        return self::generateToken();
    }
}

?>
