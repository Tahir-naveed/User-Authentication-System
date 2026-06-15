<?php
// Frontend index page - Direct requests
session_start();

// Check if user is logged in
$isLoggedIn = $_SESSION['logged_in'] ?? false;
$userName = $_SESSION['user_firstname'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Auth System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">
                <h1>🔐 Secure Auth System</h1>
            </div>
            <ul class="navbar-menu">
                <?php if ($isLoggedIn): ?>
                    <li><a href="dashboard.html">Dashboard</a></li>
                    <li><a href="profile.html">Profile</a></li>
                    <li><a href="settings.html">Settings</a></li>
                    <li><a href="#" onclick="logout()">Logout</a></li>
                    <li class="user-greeting">Welcome, <?php echo htmlspecialchars($userName); ?>!</li>
                <?php else: ?>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="register.html">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <h2>Enterprise-Grade Authentication</h2>
                <p>Secure, scalable, and robust user authentication system with advanced security features</p>
                <?php if (!$isLoggedIn): ?>
                    <div class="hero-buttons">
                        <a href="login.html" class="btn btn-primary">Login</a>
                        <a href="register.html" class="btn btn-secondary">Register</a>
                    </div>
                <?php else: ?>
                    <a href="dashboard.html" class="btn btn-primary">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </section>

        <section class="features">
            <h3>Key Features</h3>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">🔑</div>
                    <h4>Secure Authentication</h4>
                    <p>bcrypt-based password hashing with pepper for maximum security</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">📱</div>
                    <h4>Multi-Factor Authentication</h4>
                    <p>Email-based OTP for enhanced account protection</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🛡️</div>
                    <h4>CSRF Protection</h4>
                    <p>Token-based CSRF protection on all state-changing operations</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">👥</div>
                    <h4>Role-Based Access</h4>
                    <p>Fine-grained permission management with role-based access control</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">📊</div>
                    <h4>Activity Logging</h4>
                    <p>Complete login and security event logging for audit trails</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🔄</div>
                    <h4>Password Reset</h4>
                    <p>Secure password reset with token validation and expiration</p>
                </div>
            </div>
        </section>

        <section class="security-features">
            <h3>Security Implementations</h3>
            <ul class="security-list">
                <li>✅ bcrypt password hashing with cost factor 12</li>
                <li>✅ Password pepper for additional security layer</li>
                <li>✅ Session management with timeout and regeneration</li>
                <li>✅ CSRF token validation on all forms</li>
                <li>✅ HTTP-Only and Secure cookie settings</li>
                <li>✅ Email OTP verification for MFA</li>
                <li>✅ Login attempt logging and rate limiting preparation</li>
                <li>✅ User input sanitization and validation</li>
                <li>✅ SQL injection prevention with prepared statements</li>
                <li>✅ XSS protection with output escaping</li>
            </ul>
        </section>

        <footer>
            <p>&copy; 2026 Secure Auth System. All rights reserved. | Security First Approach</p>
        </footer>
    </div>

    <script>
        async function logout() {
            try {
                const csrfToken = await fetch('api/csrf-token.php').then(r => r.json());
                const response = await fetch('api/logout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `csrf_token=${csrfToken.data.token}`,
                    credentials: 'include'
                });
                
                if (response.ok) {
                    window.location.href = 'index.php';
                }
            } catch (error) {
                console.error('Logout failed:', error);
                alert('Logout failed');
            }
        }
    </script>
</body>
</html>
