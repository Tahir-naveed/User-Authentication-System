<!-- Copilot Instructions for User Authentication System -->
# User Authentication System - Project Guidelines

## Project Overview
This is a secure and scalable user authentication system built in PHP with enterprise-grade security features including bcrypt password hashing, multi-factor authentication (MFA) via email OTP, role-based access control (RBAC), and CSRF protection.

## Technology Stack
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Security:** bcrypt, CSRF tokens, HTTPS-ready

## Key Features Implemented
1. User Registration with password strength validation
2. Login/Logout with session management
3. Password reset with token-based security
4. bcrypt password hashing with pepper
5. Multi-factor authentication via email OTP
6. Role-based access control (User, Moderator, Admin)
7. CSRF protection on all state-changing operations
8. Session timeout and regeneration
9. Login attempt logging
10. Comprehensive input validation and sanitization

## Important Files
- `config/config.php` - Application configuration
- `config/Database.php` - Database connection
- `src/Auth/User.php` - Authentication logic
- `src/Security/CSRF.php` - CSRF protection
- `src/Security/RBAC.php` - Access control
- `public/api/` - REST API endpoints
- `database/schema.sql` - Database schema

## Setup Requirements
1. PHP 7.4 or higher
2. MySQL 5.7 or higher
3. Web server (Apache with mod_rewrite or equivalent)
4. Configure `.env` file from `.env.example`
5. Import database schema: `mysql -u root -p auth_system < database/schema.sql`

## Environment Configuration
See `.env.example` for required variables:
- Database credentials
- Email/SMTP settings
- Security keys (PASSWORD_PEPPER, JWT_SECRET)
- Application environment settings

## Security Best Practices
- All passwords are bcrypt hashed with cost 12 and pepper
- CSRF tokens on all POST/PUT/DELETE requests
- Prepared statements prevent SQL injection
- Input validation and output escaping for XSS prevention
- Session regeneration on successful login
- HTTP-Only and Secure cookie flags enabled
- Login attempts are logged for audit trails

## API Endpoints Structure
- Authentication: `/api/register.php`, `/api/login.php`, `/api/logout.php`
- Password: `/api/forgot-password.php`, `/api/reset-password.php`
- User: `/api/profile.php`, `/api/change-password.php`
- 2FA: `/api/enable-2fa.php`, `/api/disable-2fa.php`
- Admin: `/api/admin/users.php`, `/api/admin/change-role.php`

## Default Test Account (Change in Production!)
- Email: admin@example.com
- Password: Admin@12345

## Common Development Tasks
- **Add new endpoint:** Create file in `/public/api/`, follow existing pattern
- **Modify security settings:** Edit `config/config.php`
- **Update database schema:** Modify `database/schema.sql`
- **Add new permission:** Insert into `permissions` table
- **Change password policy:** Update `Input::validatePasswordStrength()` in `src/Security/Input.php`

## Deployment Checklist
- [ ] Change `.env` to production mode
- [ ] Enable HTTPS and set APP_URL to HTTPS
- [ ] Change all default passwords
- [ ] Update PASSWORD_PEPPER and JWT_SECRET to secure random values
- [ ] Configure proper SMTP for email sending
- [ ] Set appropriate file permissions
- [ ] Enable database backups
- [ ] Configure Web Application Firewall (WAF)
- [ ] Implement rate limiting
- [ ] Review and harden security headers

## Testing
- Run through complete user flow: Register → Verify Email → Login → 2FA → Dashboard
- Test CSRF protection by removing token from request
- Test SQL injection attempts in forms
- Test session timeout
- Test password reset flow
- Test admin user management
