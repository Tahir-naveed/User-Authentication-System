<?php

namespace App\Mail;

class Mailer
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $from;
    private $fromName;

    public function __construct()
    {
        $this->host = MAIL_HOST;
        $this->port = MAIL_PORT;
        $this->username = MAIL_USERNAME;
        $this->password = MAIL_PASSWORD;
        $this->from = MAIL_FROM;
        $this->fromName = MAIL_FROM_NAME;
    }

    /**
     * Send OTP email
     */
    public function sendOTPEmail($toEmail, $otp, $userName)
    {
        $subject = "Your OTP - Auth System";
        
        $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .otp { font-size: 24px; font-weight: bold; color: #4CAF50; text-align: center; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; padding: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Secure Auth System</h1>
                </div>
                <div class='content'>
                    <p>Hello $userName,</p>
                    <p>You requested to login to your account. Here's your One-Time Password (OTP):</p>
                    <div class='otp'>$otp</div>
                    <p>This OTP will expire in 5 minutes.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                    <p>Never share this OTP with anyone.</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2026 Secure Auth System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->send($toEmail, $subject, $body);
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail($toEmail, $resetToken, $userName)
    {
        $resetLink = APP_URL . "/reset-password.php?token=" . urlencode($resetToken);
        
        $subject = "Password Reset Request - Auth System";
        
        $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { background-color: #4CAF50; color: white; padding: 10px 20px; text-align: center; display: inline-block; text-decoration: none; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; padding: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Secure Auth System</h1>
                </div>
                <div class='content'>
                    <p>Hello $userName,</p>
                    <p>We received a request to reset your password. Click the link below to proceed:</p>
                    <p><a href='$resetLink' class='button'>Reset Password</a></p>
                    <p>This link will expire in 24 hours.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2026 Secure Auth System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->send($toEmail, $subject, $body);
    }

    /**
     * Send welcome email
     */
    public function sendWelcomeEmail($toEmail, $userName)
    {
        $subject = "Welcome to Auth System";
        
        $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .footer { text-align: center; color: #999; font-size: 12px; padding: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Welcome to Secure Auth System</h1>
                </div>
                <div class='content'>
                    <p>Hello $userName,</p>
                    <p>Welcome to our secure authentication system! Your account has been successfully created.</p>
                    <p>You can now login to your account and explore all the features we have to offer.</p>
                    <p>For security, we recommend enabling Two-Factor Authentication in your settings.</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2026 Secure Auth System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->send($toEmail, $subject, $body);
    }

    /**
     * Generic send email method
     */
    private function send($toEmail, $subject, $body)
    {
        // For development, use PHP's mail function
        // For production, use a proper SMTP library like PHPMailer or SwiftMailer

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . $this->fromName . " <" . $this->from . ">\r\n";
        $headers .= "Reply-To: " . $this->from . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // In production, implement proper SMTP sending here
        // For now, using mail function
        if (APP_ENV === 'production') {
            // Use PHPMailer or similar
            return mail($toEmail, $subject, $body, $headers);
        } else {
            // For development, just log it
            error_log("Email would be sent to: $toEmail - Subject: $subject");
            return true;
        }
    }
}

?>
