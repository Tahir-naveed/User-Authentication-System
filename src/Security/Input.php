<?php

namespace App\Security;

class Input
{
    /**
     * Sanitize string input
     */
    public static function sanitizeString($input)
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize email
     */
    public static function sanitizeEmail($email)
    {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }

    /**
     * Validate email
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Sanitize for SQL
     */
    public static function sanitizeSQL($input)
    {
        return addslashes(trim($input));
    }

    /**
     * Get safe POST value
     */
    public static function getPost($key, $default = '')
    {
        return isset($_POST[$key]) ? self::sanitizeString($_POST[$key]) : $default;
    }

    /**
     * Get safe GET value
     */
    public static function getGet($key, $default = '')
    {
        return isset($_GET[$key]) ? self::sanitizeString($_GET[$key]) : $default;
    }

    /**
     * Get safe REQUEST value
     */
    public static function getRequest($key, $default = '')
    {
        return isset($_REQUEST[$key]) ? self::sanitizeString($_REQUEST[$key]) : $default;
    }

    /**
     * Validate password strength
     */
    public static function validatePasswordStrength($password)
    {
        $strength = 0;
        
        // Length check
        if (strlen($password) >= 8) $strength++;
        if (strlen($password) >= 12) $strength++;
        
        // Character variety checks
        if (preg_match('/[a-z]/', $password)) $strength++;
        if (preg_match('/[A-Z]/', $password)) $strength++;
        if (preg_match('/[0-9]/', $password)) $strength++;
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $strength++;

        return $strength >= 4; // Strong password
    }

    /**
     * Escape output safely
     */
    public static function escape($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

?>
