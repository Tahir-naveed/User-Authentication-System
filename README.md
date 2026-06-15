# 🔐 Secure & Scalable User Authentication System

A comprehensive, enterprise-grade authentication system built with PHP featuring robust security measures, multi-factor authentication, role-based access control, and more.

## ✨ Features

### Core Authentication
- ✅ **User Registration** - Secure account creation with password strength validation
- ✅ **Login/Logout** - Session-based authentication with timeout management
- ✅ **Password Reset** - Secure token-based password recovery
- ✅ **Password Hashing** - bcrypt hashing with configurable cost factor (12) and pepper

### Security Features
- ✅ **Multi-Factor Authentication (MFA)** - Email OTP verification (6-digit, 5-minute expiry)
- ✅ **CSRF Protection** - Token-based CSRF prevention on all state-changing operations
- ✅ **Session Management** - Secure session configuration with timeouts and regeneration
- ✅ **HTTPS Support** - HTTP-Only and Secure cookie flags
- ✅ **Input Validation** - Server-side validation and sanitization
- ✅ **SQL Injection Prevention** - Prepared statements for all queries
- ✅ **XSS Protection** - Output escaping and HTML entity encoding

### Access Control
- ✅ **Role-Based Access Control (RBAC)** - User, Moderator, and Admin roles
- ✅ **Permission Management** - Fine-grained permission system
- ✅ **Admin Panel** - User management and role assignment

### Logging & Audit
- ✅ **Login Attempt Logging** - Track successful and failed login attempts
- ✅ **Activity Tracking** - IP address and user agent logging
- ✅ **Audit Trail** - Complete security event logging

## 🏗️ Project Structure

```
User Authentication System/
├── config/
│   ├── config.php              # Application configuration
│   └── Database.php            # Database connection class
├── src/
│   ├── Auth/
│   │   ├── User.php           # User authentication logic
│   │   └── Session.php        # Session management
│   ├── Security/
│   │   ├── CSRF.php           # CSRF token generation and validation
│   │   ├── RBAC.php           # Role-based access control
│   │   └── Input.php          # Input validation and sanitization
│   ├── Mail/
│   │   └── Mailer.php         # Email sending functionality
│   ├── Utils/
│   │   └── Response.php       # JSON response handling
│   └── autoload.php           # PSR-4 autoloader
├── public/
│   ├── index.php              # Home page
│   ├── login.html             # Login page
│   ├── register.html          # Registration page
│   ├── verify-otp.html        # OTP verification page
│   ├── forgot-password.html   # Password reset request
│   ├── dashboard.html         # User dashboard
│   ├── profile.html           # User profile
│   ├── settings.html          # Account settings
│   ├── css/
│   │   └── style.css          # Stylesheet
│   └── api/
│       ├── register.php       # Registration endpoint
│       ├── login.php          # Login endpoint
│       ├── verify-otp.php     # OTP verification endpoint
│       ├── logout.php         # Logout endpoint
│       ├── forgot-password.php # Password reset request endpoint
│       ├── reset-password.php  # Password reset completion endpoint
│       ├── profile.php        # User profile endpoint
│       ├── csrf-token.php     # CSRF token endpoint
│       ├── enable-2fa.php     # Enable 2FA endpoint
│       ├── disable-2fa.php    # Disable 2FA endpoint
│       ├── change-password.php # Change password endpoint
│       └── admin/
│           ├── users.php      # List all users (admin only)
│           └── change-role.php # Change user role (admin only)
├── database/
│   ├── schema.sql             # Database schema and migrations
│   └── import.sh              # Database import script
├── .env.example               # Environment configuration template
└── README.md                  # This file
```

## 🚀 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite (or similar web server)
- Composer (optional, for dependencies)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   cd "e:\User Authentication System"
   ```

2. **Configure environment variables**
   ```bash
   # Copy example file
   cp .env.example .env
   
   # Edit .env with your configuration
   nano .env
   ```

3. **Create database**
   ```bash
   # Using MySQL CLI
   mysql -u root -p
   CREATE DATABASE auth_system;
   ```

4. **Import database schema**
   ```bash
   # Using MySQL CLI
   mysql -u root -p auth_system < database/schema.sql
   ```

5. **Set file permissions**
   ```bash
   # Linux/Mac
   chmod 755 public/
   chmod 644 public/*.html public/*.php
   chmod 755 public/api/
   chmod 644 public/api/*.php
   ```

6. **Configure web server**
   
   For Apache, create `.htaccess` in root:
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteBase /
       RewriteCond %{REQUEST_FILENAME} !-f
       RewriteCond %{REQUEST_FILENAME} !-d
       RewriteRule ^(.*)$ index.php/$1 [L]
   </IfModule>
   ```

7. **Access the application**
   ```
   http://localhost/User%20Authentication%20System/public/
   ```

## 🔑 Default Credentials

After database import, use these credentials to login:
- Email: `admin@example.com`
- Password: `Admin@12345`

(Change these immediately in production!)

## 🛡️ Security Configuration

### Password Requirements
- Minimum 8 characters
- Must include uppercase letters (A-Z)
- Must include lowercase letters (a-z)
- Must include numbers (0-9)
- Must include special characters (!@#$%^&*)

### Session Configuration
- Timeout: 1 hour (configurable via `SESSION_TIMEOUT` in config)
- HTTP-Only cookies: Enabled
- Secure cookies: Enabled (HTTPS only)
- SameSite: Strict

### MFA Configuration
- OTP Length: 6 digits
- OTP Expiry: 5 minutes
- Max OTP Attempts: 3

## 📊 Database Schema

### Tables
- **users** - User accounts and authentication data
- **otp_codes** - One-time passwords for MFA
- **password_resets** - Password reset tokens
- **login_logs** - Login attempt tracking
- **permissions** - System permissions
- **role_permissions** - Role and permission mappings

## 🔌 API Endpoints

### Authentication
- `POST /api/register.php` - Register new user
- `POST /api/login.php` - Login user
- `POST /api/verify-otp.php` - Verify OTP for MFA
- `POST /api/logout.php` - Logout user
- `POST /api/forgot-password.php` - Request password reset
- `POST /api/reset-password.php` - Complete password reset

### User
- `GET /api/profile.php` - Get user profile
- `POST /api/change-password.php` - Change password
- `POST /api/enable-2fa.php` - Enable 2FA
- `POST /api/disable-2fa.php` - Disable 2FA
- `GET /api/csrf-token.php` - Get CSRF token

### Admin
- `GET /api/admin/users.php` - List all users
- `POST /api/admin/change-role.php` - Change user role

## 🔐 Security Best Practices Implemented

1. **Password Security**
   - bcrypt hashing with cost factor 12
   - Password pepper for additional layer
   - No plaintext passwords stored

2. **Session Security**
   - Session regeneration on login
   - Session timeout after inactivity
   - Secure session cookie configuration

3. **CSRF Protection**
   - Token generation and validation
   - SameSite cookie attribute
   - Token rotation on sensitive actions

4. **Input Security**
   - Server-side validation
   - Parameterized queries (prepared statements)
   - Input sanitization and escaping

5. **Output Security**
   - HTML entity encoding
   - XSS prevention measures
   - Content Security Policy ready

6. **Authentication Security**
   - Multi-factor authentication (MFA)
   - Email-based OTP verification
   - Login attempt logging
   - Account status management

## 🧪 Testing

### Manual Testing
1. Register a new account
2. Login with credentials
3. Enable 2FA and verify OTP flow
4. Test password reset
5. Try admin functions (change user roles)
6. Test CSRF protection
7. Session timeout verification

### Security Testing
```bash
# SQL Injection test
Email: admin' OR '1'='1
Password: anything

# XSS test
Name: <script>alert('XSS')</script>

# CSRF test (without token)
# Should fail with 403 error
```

## 📝 Configuration

Edit `.env` file to customize:
```
APP_ENV=development|production
APP_DEBUG=true|false
DB_HOST=localhost
DB_PORT=3306
DB_NAME=auth_system
DB_USER=root
DB_PASSWORD=your_password
PASSWORD_PEPPER=your_secure_pepper
JWT_SECRET=your_jwt_secret
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
```

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database exists: `CREATE DATABASE auth_system;`

### Email Not Sending
- Configure SMTP credentials in `.env`
- In development mode, emails are logged to error_log
- Check mail server settings

### Session Issues
- Clear browser cookies
- Verify `/tmp` directory is writable (Linux)
- Check `session.save_path` in php.ini

### CSRF Token Errors
- Ensure cookies are enabled
- Clear browser cache
- Regenerate token from `/api/csrf-token.php`

## 📈 Performance Optimization

1. **Database Indexing** - Indexed on frequently queried fields
2. **Session Optimization** - Garbage collection configured
3. **CSS/JS** - Minified and organized
4. **Query Optimization** - Prepared statements reduce overhead

## 🔄 Future Enhancements

- [ ] Social login integration (Google, GitHub, Facebook)
- [ ] Two-factor authentication via SMS or authenticator app
- [ ] Account recovery codes
- [ ] Device fingerprinting
- [ ] Biometric authentication
- [ ] API token authentication
- [ ] Rate limiting on endpoints
- [ ] Advanced analytics dashboard
- [ ] GDPR compliance features
- [ ] Passwordless authentication

## 📄 License

This project is provided as-is for educational and commercial use.

## 📧 Support

For issues or questions, please refer to the documentation or create an issue in the repository.

## ⚠️ Important Security Notes

1. **Change default credentials immediately in production**
2. **Use HTTPS in production (not HTTP)**
3. **Keep all dependencies updated**
4. **Regularly review security logs**
5. **Implement rate limiting for production**
6. **Use a proper SMTP service for emails**
7. **Store sensitive configuration in environment variables**
8. **Regularly backup the database**
9. **Implement Web Application Firewall (WAF)**
10. **Conduct regular security audits**

---

**Version:** 1.0.0  
**Last Updated:** June 2026  
**Status:** Production Ready ✅
