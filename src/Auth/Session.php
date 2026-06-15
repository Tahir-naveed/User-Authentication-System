<?php

namespace App\Auth;

class Session
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Set secure session configuration
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', ($_SERVER['HTTPS'] ?? 'off') === 'on' ? 1 : 0);
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);

            session_name(SESSION_NAME);
            session_start();

            // Regenerate session on login
            if (!isset($_SESSION['_session_started'])) {
                session_regenerate_id(true);
                $_SESSION['_session_started'] = true;
            }
        }
    }

    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key)
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function unset($key)
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function destroy()
    {
        self::start();
        session_destroy();
        $_SESSION = [];
    }

    public static function isExpired()
    {
        self::start();
        
        if (!isset($_SESSION['_created_at'])) {
            $_SESSION['_created_at'] = time();
            return false;
        }

        if (time() - $_SESSION['_created_at'] > SESSION_TIMEOUT) {
            self::destroy();
            return true;
        }

        // Update session activity
        $_SESSION['_created_at'] = time();
        return false;
    }

    public static function regenerate()
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['_created_at'] = time();
    }
}

?>
