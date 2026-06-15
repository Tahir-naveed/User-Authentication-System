<?php

namespace App\Auth;

use App\Config\Database;
use PDO;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Register a new user
     */
    public function register($email, $password, $firstname, $lastname, $role = 'user')
    {
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        // Check if user already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Validate password strength
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }

        // Hash password
        $hashedPassword = password_hash($password . PASSWORD_PEPPER, PASSWORD_BCRYPT, ['cost' => 12]);

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO users (email, password, firstname, lastname, role, created_at) 
                 VALUES (?, ?, ?, ?, ?, NOW())"
            );
            
            $stmt->execute([$email, $hashedPassword, $firstname, $lastname, $role]);
            $userId = $this->db->lastInsertId();

            return [
                'success' => true,
                'message' => 'User registered successfully',
                'userId' => $userId
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }

    /**
     * Login user
     */
    public function login($email, $password)
    {
        $stmt = $this->db->prepare(
            "SELECT id, email, password, firstname, lastname, role, two_factor_enabled, account_status 
             FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Log failed attempt
            $this->logLoginAttempt($email, false);
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Check if account is locked
        if ($user['account_status'] === 'locked') {
            return ['success' => false, 'message' => 'Account is locked. Please contact support'];
        }

        // Verify password
        if (!password_verify($password . PASSWORD_PEPPER, $user['password'])) {
            $this->logLoginAttempt($email, false);
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Log successful attempt
        $this->logLoginAttempt($email, true);

        // Check if 2FA is enabled
        if ($user['two_factor_enabled']) {
            // Generate OTP
            $otp = $this->generateOTP($user['id']);
            
            return [
                'success' => true,
                'message' => 'OTP sent to email',
                'mfa_required' => true,
                'userId' => $user['id'],
                'otp' => $otp // In production, don't return this to frontend
            ];
        }

        return [
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'firstname' => $user['firstname'],
                'lastname' => $user['lastname'],
                'role' => $user['role']
            ]
        ];
    }

    /**
     * Get user by ID
     */
    public function getUserById($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT id, email, firstname, lastname, role, two_factor_enabled, account_status 
             FROM users WHERE id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    /**
     * Update user password
     */
    public function updatePassword($userId, $newPassword)
    {
        if (strlen($newPassword) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }

        $hashedPassword = password_hash($newPassword . PASSWORD_PEPPER, PASSWORD_BCRYPT, ['cost' => 12]);

        try {
            $stmt = $this->db->prepare(
                "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?"
            );
            $stmt->execute([$hashedPassword, $userId]);

            return ['success' => true, 'message' => 'Password updated successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update password'];
        }
    }

    /**
     * Enable 2FA for user
     */
    public function enableTwoFA($userId)
    {
        try {
            $stmt = $this->db->prepare("UPDATE users SET two_factor_enabled = 1 WHERE id = ?");
            $stmt->execute([$userId]);
            return ['success' => true, 'message' => '2FA enabled successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to enable 2FA'];
        }
    }

    /**
     * Disable 2FA for user
     */
    public function disableTwoFA($userId)
    {
        try {
            $stmt = $this->db->prepare("UPDATE users SET two_factor_enabled = 0 WHERE id = ?");
            $stmt->execute([$userId]);
            return ['success' => true, 'message' => '2FA disabled successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to disable 2FA'];
        }
    }

    /**
     * Generate OTP for user
     */
    private function generateOTP($userId)
    {
        $otp = str_pad(mt_rand(0, 999999), OTP_LENGTH, '0', STR_PAD_LEFT);
        $expiryTime = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY . ' seconds'));

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO otp_codes (user_id, code, expiry_time, created_at) 
                 VALUES (?, ?, ?, NOW())"
            );
            $stmt->execute([$userId, $otp, $expiryTime]);
            return $otp;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOTP($userId, $otp)
    {
        $stmt = $this->db->prepare(
            "SELECT id FROM otp_codes 
             WHERE user_id = ? AND code = ? AND expiry_time > NOW() AND verified = 0
             ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->execute([$userId, $otp]);
        
        if ($stmt->rowCount() === 0) {
            return ['success' => false, 'message' => 'Invalid or expired OTP'];
        }

        // Mark OTP as verified
        $stmt = $this->db->prepare("UPDATE otp_codes SET verified = 1 WHERE user_id = ? AND code = ?");
        $stmt->execute([$userId, $otp]);

        return ['success' => true, 'message' => 'OTP verified successfully'];
    }

    /**
     * Log login attempt
     */
    private function logLoginAttempt($email, $success)
    {
        $status = $success ? 'success' : 'failed';
        
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO login_logs (email, status, ip_address, user_agent, logged_at) 
                 VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->execute([
                $email,
                $status,
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
        } catch (\Exception $e) {
            // Silent fail for logging
        }
    }

    /**
     * Request password reset
     */
    public function requestPasswordReset($email)
    {
        $stmt = $this->db->prepare("SELECT id, email FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Don't reveal if email exists
            return ['success' => true, 'message' => 'If email exists, reset link will be sent'];
        }

        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO password_resets (user_id, token, expiry_time, created_at) 
                 VALUES (?, ?, ?, NOW())"
            );
            $stmt->execute([$user['id'], hash('sha256', $token), $expiryTime]);

            // Send reset email (implement email sending)
            // sendPasswordResetEmail($email, $token);

            return ['success' => true, 'message' => 'If email exists, reset link will be sent'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to process request'];
        }
    }

    /**
     * Verify password reset token
     */
    public function verifyResetToken($token)
    {
        $stmt = $this->db->prepare(
            "SELECT user_id FROM password_resets 
             WHERE token = ? AND expiry_time > NOW() AND used = 0"
        );
        $stmt->execute([hash('sha256', $token)]);
        $result = $stmt->fetch();

        return $result ? ['success' => true, 'userId' => $result['user_id']] : ['success' => false];
    }

    /**
     * Complete password reset
     */
    public function completePasswordReset($token, $newPassword)
    {
        $tokenVerify = $this->verifyResetToken($token);
        if (!$tokenVerify['success']) {
            return ['success' => false, 'message' => 'Invalid or expired token'];
        }

        $userId = $tokenVerify['userId'];
        $result = $this->updatePassword($userId, $newPassword);

        if ($result['success']) {
            // Mark token as used
            $stmt = $this->db->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
            $stmt->execute([hash('sha256', $token)]);
        }

        return $result;
    }
}

?>
