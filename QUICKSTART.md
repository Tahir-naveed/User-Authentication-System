# Quick Start Guide - Secure Authentication System

## 🚀 5-Minute Setup

### Step 1: Create Database
```bash
mysql -u root -p
CREATE DATABASE auth_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Step 2: Import Schema
```bash
mysql -u root -p auth_system < database/schema.sql
```

### Step 3: Configure Environment
```bash
# Copy example configuration
cp .env.example .env

# Edit .env file with your settings
# DB_HOST=localhost
# DB_NAME=auth_system
# DB_USER=root
# DB_PASSWORD=your_password
```

### Step 4: Start Development Server (PHP 7.4+)
```bash
# From project root
php -S localhost:8000 -t public
```

### Step 5: Access Application
```
http://localhost:8000/
```

## 📝 Test Login

Use these credentials after database import:
- **Email:** admin@example.com
- **Password:** Admin@12345

⚠️ **IMPORTANT:** Change these credentials immediately in production!

## 🧪 Quick Test Flow

1. **Visit Home Page**
   - Navigate to http://localhost:8000/

2. **Register New Account**
   - Click "Register"
   - Fill in details with strong password
   - Submit form

3. **Login**
   - Click "Login"
   - Enter registered email and password
   - Should redirect to dashboard

4. **Test 2FA** (Optional)
   - Go to Dashboard → Enable 2FA
   - Logout and login again
   - Should prompt for OTP (check development logs)

5. **Admin Features**
   - Login with admin account
   - Dashboard shows "Manage Users" button
   - Click to view all users

## 🔧 Configuration Tips

### For Development
```php
// In .env
APP_ENV=development
APP_DEBUG=true
```

### For Production
```php
// In .env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### Email Configuration
For production email sending, configure SMTP:
```
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

## 📁 Project Structure Quick Reference

```
public/                    # Web-accessible files
├── index.php             # Home page
├── login.html            # Login page
├── register.html         # Registration
├── dashboard.html        # User dashboard
├── api/                  # REST API endpoints
└── css/                  # Stylesheets

src/                       # Application logic
├── Auth/                 # Authentication classes
├── Security/             # Security utilities
├── Mail/                 # Email handling
└── Utils/                # Helper functions

config/                    # Configuration files
├── config.php            # Main config
└── Database.php          # Database class

database/                  # Database files
└── schema.sql            # Database schema
```

## 🔐 Security Checklist

- [ ] Change default admin password
- [ ] Update PASSWORD_PEPPER in .env
- [ ] Set strong JWT_SECRET in .env
- [ ] Enable HTTPS in production
- [ ] Configure proper SMTP credentials
- [ ] Set appropriate file permissions
- [ ] Review security headers in .htaccess
- [ ] Enable database backups
- [ ] Implement rate limiting
- [ ] Regular security audits

## ❓ Common Issues & Solutions

### Issue: "Database Connection Error"
**Solution:** 
- Verify MySQL is running
- Check database credentials in .env
- Ensure database exists: `CREATE DATABASE auth_system;`

### Issue: "Class not found" error
**Solution:**
- Verify PSR-4 autoloader is properly configured
- Check that class files are in correct directories
- Clear any opcode cache if using PHP extensions

### Issue: CSRF token validation fails
**Solution:**
- Clear browser cookies
- Ensure session is properly started
- Check cookies are enabled in browser
- Verify token endpoint is accessible

### Issue: Email not sending
**Solution:**
- In development, emails are logged (check error_log)
- For production, configure SMTP in .env
- Verify email credentials are correct
- Check firewall/port settings

### Issue: 404 on API endpoints
**Solution:**
- Ensure .htaccess is properly configured
- Verify mod_rewrite is enabled in Apache
- Check file permissions (755 for folders, 644 for files)
- Verify public folder is web root

## 📚 Additional Resources

- See `README.md` for complete documentation
- See `.github/copilot-instructions.md` for project guidelines
- See `database/schema.sql` for database structure
- See API endpoint files for implementation details

## 🆘 Need Help?

1. Check the README.md for detailed documentation
2. Review the copilot-instructions.md for project guidelines
3. Examine example API endpoint files in public/api/
4. Check browser console for frontend errors
5. Review server logs for backend errors

---

**Version:** 1.0.0  
**Last Updated:** June 2026  
**Status:** Ready to Use ✅
