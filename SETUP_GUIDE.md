# Setup Guide - User Authentication System

## Quick Start Options

You have three options to run this project:

### Option 1: Docker Compose (Recommended - Easiest)

This approach requires only Docker to be installed.

**Prerequisites:**
- Docker Desktop (https://www.docker.com/products/docker-desktop)

**Steps:**
1. Install Docker Desktop
2. Open PowerShell in project directory
3. Run: `docker-compose up --build`
4. Access: http://localhost:8000
5. MySQL accessible at: localhost:3306
   - User: `auth_user`
   - Password: `auth_password`
   - Database: `auth_system`

**Stop the server:**
```
docker-compose down
```

---

### Option 2: Manual Installation (PHP + MySQL)

This approach installs PHP and MySQL separately on your system.

**Prerequisites:**
- PHP 7.4+ (https://www.php.net/downloads)
- MySQL 5.7+ (https://dev.mysql.com/downloads/mysql/)

**Step 1: Install PHP**

1. Download PHP 8.2 Non Thread Safe for Windows from https://www.php.net/downloads
2. Extract to `C:\php`
3. Add to Windows PATH:
   - Press Win + X → System
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System variables", click "Path" → Edit
   - Add: `C:\php`
   - Click OK and restart PowerShell
4. Verify: `php --version`

**Step 2: Install MySQL**

1. Download MySQL from https://dev.mysql.com/downloads/mysql/
2. Run installer and follow setup wizard
3. Install as Windows Service (recommended)
4. Remember the root password you set
5. Verify: `mysql --version`

**Step 3: Create Database**

Open PowerShell and run:
```powershell
mysql -u root -p < "e:\User Authentication System\database\schema.sql"
```
When prompted, enter your MySQL root password.

**Step 4: Configure Environment**

Edit `.env` file in project root with your database credentials:
```
DB_HOST=127.0.0.1
DB_USER=root
DB_PASSWORD=your_mysql_password
```

**Step 5: Install PHP Extensions**

Copy `php.ini-development` to `php.ini` in `C:\php` and uncomment:
```
extension=pdo_mysql
extension=curl
extension=openssl
extension=mbstring
```

**Step 6: Start PHP Server**

```powershell
cd "e:\User Authentication System"
php -S localhost:8000 -t public
```

Access: http://localhost:8000

---

### Option 3: XAMPP/WAMP (Alternative All-in-One)

Pre-packaged solutions with Apache, PHP, and MySQL included.

**XAMPP (Cross-platform):**
1. Download from https://www.apachefriends.org/
2. Install with PHP and MySQL options
3. Start Apache and MySQL from Control Panel
4. Place project in `C:\xampp\htdocs\auth-system\`
5. Access via http://localhost/auth-system/public/

**WAMP (Windows only):**
1. Download from http://www.wampserver.com/
2. Install and start services
3. Place project in `C:\wamp64\www\auth-system\`
4. Access via http://localhost/auth-system/public/

---

## Development Server (Node.js Preview)

A preview server is already running on http://localhost:8000 using Node.js.

**Features:**
- Mock API endpoints
- File serving
- Static asset delivery

**Stop:**
```powershell
# Stop the process in terminal
Ctrl + C
```

---

## Environment Variables Reference

Key `.env` settings:

| Variable | Description | Example |
|----------|-------------|---------|
| `APP_ENV` | Application environment | `development` or `production` |
| `DB_HOST` | MySQL host | `127.0.0.1` |
| `DB_USER` | MySQL user | `root` |
| `DB_PASSWORD` | MySQL password | your_password |
| `PASSWORD_PEPPER` | Password hashing pepper (32+ chars) | random string |
| `JWT_SECRET` | JWT signing secret (32+ chars) | random string |
| `MAIL_HOST` | SMTP server | `smtp.gmail.com` |

---

## Troubleshooting

**PHP command not found:**
- Ensure PHP is added to Windows PATH
- Restart PowerShell after adding to PATH
- Use full path: `C:\php\php.exe -S localhost:8000`

**MySQL connection failed:**
- Verify MySQL service is running: `Get-Service mysql* | Start-Service`
- Check credentials in `.env`
- Ensure database is created

**Port 8000 already in use:**
- Use different port: `php -S localhost:9000 -t public`
- Or kill process: `netstat -ano | findstr :8000`

**CORS issues:**
- Ensure CORS headers are set in API responses
- Check browser console for specific errors

---

## Testing the System

1. **Register:** http://localhost:8000/register.html
2. **Login:** http://localhost:8000/login.html
3. **Dashboard:** http://localhost:8000/dashboard.html (requires login)
4. **API Test:** http://localhost:8000/api/csrf-token.php

---

## Database Setup Verification

Once MySQL is running, verify tables were created:

```sql
USE auth_system;
SHOW TABLES;
DESC users;
DESC otp_codes;
DESC password_resets;
DESC login_logs;
DESC permissions;
DESC role_permissions;
```

Expected tables: 6 tables with proper schema

---

## Security Notes

**Before production deployment:**

1. Change `.env` values:
   - `PASSWORD_PEPPER` → Random 32+ character string
   - `JWT_SECRET` → Random 32+ character string
   - `DB_PASSWORD` → Strong password

2. Set `APP_ENV=production`

3. Enable HTTPS (use reverse proxy or SSL certificate)

4. Configure email properly for OTP sending

5. Review CORS settings for your domain

6. Implement rate limiting

7. Set up proper logging

---

## Default Test Account

**Email:** admin@example.com  
**Password:** Admin@12345

**⚠️ Change these credentials before production use!**

---

## File Structure

```
User Authentication System/
├── public/              # Web root (served to clients)
│   ├── api/            # REST API endpoints
│   ├── css/            # Stylesheets
│   ├── index.php       # Landing page
│   └── *.html          # Frontend pages
├── src/                # PHP classes
│   ├── Auth/           # Authentication classes
│   ├── Security/       # Security utilities
│   ├── Mail/           # Email handling
│   └── Utils/          # Helper functions
├── database/           # Database schema
├── config/             # Configuration
├── .env                # Environment variables
└── docker-compose.yml  # Docker setup
```

---

## Support

For issues or questions:
1. Check the error logs
2. Review the `.env` configuration
3. Verify database connection
4. Check browser console for frontend errors

---

Generated: June 2026
Version: 1.0
