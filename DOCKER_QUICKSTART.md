# Docker Quick Start Guide

## What is Docker?

Docker is a containerization platform that packages your entire application (PHP, MySQL, etc.) into a container. No need to install individual components on your system.

## Prerequisites

**Download and install Docker Desktop:**
- **Windows:** https://www.docker.com/products/docker-desktop
- **macOS:** https://www.docker.com/products/docker-desktop
- **Linux:** `sudo apt-get install docker-compose`

Verify installation:
```powershell
docker --version
docker-compose --version
```

## Quick Start

### 1. Start the Application

Navigate to project directory in PowerShell:
```powershell
cd "e:\User Authentication System"
docker-compose up --build
```

Wait for output:
```
auth_system_php is healthy
auth_system_mysql is healthy
```

### 2. Access the Application

- **Web Interface:** http://localhost:8000
- **MySQL Database:** localhost:3306
  - Username: `auth_user`
  - Password: `auth_password`
  - Database: `auth_system`

### 3. Stop the Application

Press `Ctrl+C` in PowerShell, then:
```powershell
docker-compose down
```

## Common Commands

```powershell
# Start in background
docker-compose up -d

# View logs
docker-compose logs -f

# Access MySQL shell
docker exec -it auth_system_mysql mysql -u root -ppassword auth_system

# Execute PHP command
docker exec auth_system_php php --version

# Stop containers
docker-compose stop

# Remove containers (keeps data)
docker-compose down

# Remove everything including data
docker-compose down -v

# Rebuild after code changes
docker-compose up --build
```

## Troubleshooting

**Port 8000 already in use:**
Edit `docker-compose.yml`:
```yaml
ports:
  - "9000:80"  # Change 8000 to any available port
```

**MySQL connection failed:**
```powershell
# Check MySQL container is running
docker ps

# View MySQL logs
docker logs auth_system_mysql
```

**Changes not reflecting:**
```powershell
# Rebuild containers
docker-compose down
docker-compose up --build
```

**Permission denied on Linux:**
```bash
sudo docker-compose up --build
```

## Development Workflow

1. Edit PHP files in `src/` or `public/`
2. Save changes
3. Refresh browser (changes apply immediately)
4. For new PHP extensions, run `docker-compose up --build`

## Database Backup

```powershell
# Export database
docker exec auth_system_mysql mysqldump -u auth_user -pauth_password auth_system > backup.sql

# Import database
docker exec -i auth_system_mysql mysql -u auth_user -pauth_password auth_system < backup.sql
```

## Docker Hub Images Used

- **PHP:** `php:8.2-apache`
- **MySQL:** `mysql:8.0`

For custom versions, edit `docker-compose.yml` image tags.

## System Requirements

- **Disk Space:** ~2GB for images
- **RAM:** 2GB minimum (4GB recommended)
- **CPU:** 2 cores minimum

## Next Steps

1. Access http://localhost:8000
2. Register a new account
3. Test login/logout
4. Try the 2FA OTP functionality
5. Explore the dashboard

Happy coding! 🚀
