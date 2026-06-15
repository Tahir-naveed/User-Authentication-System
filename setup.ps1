# Quick Start Setup Script for Windows
# Run with: powershell -ExecutionPolicy Bypass -File setup.ps1

Write-Host "================================"
Write-Host "Auth System Setup Script"
Write-Host "================================" -ForegroundColor Cyan
Write-Host ""

# Check PHP
Write-Host "Checking PHP installation..." -ForegroundColor Yellow
$phpCheck = Get-Command php -ErrorAction SilentlyContinue
if ($phpCheck) {
    $phpVersion = & php --version | Select-Object -First 1
    Write-Host "✓ PHP found: $phpVersion" -ForegroundColor Green
} else {
    Write-Host "✗ PHP not found. Please install PHP 7.4+" -ForegroundColor Red
    Write-Host "  Download: https://www.php.net/downloads"
    Read-Host "Press Enter after installing PHP"
}

# Check MySQL
Write-Host "Checking MySQL installation..." -ForegroundColor Yellow
$mysqlCheck = Get-Command mysql -ErrorAction SilentlyContinue
if ($mysqlCheck) {
    $mysqlVersion = & mysql --version
    Write-Host "✓ MySQL found: $mysqlVersion" -ForegroundColor Green
} else {
    Write-Host "✗ MySQL not found. Please install MySQL 5.7+" -ForegroundColor Red
    Write-Host "  Download: https://dev.mysql.com/downloads/mysql/"
    Read-Host "Press Enter after installing MySQL"
}

# Database setup
Write-Host ""
Write-Host "Setting up database..." -ForegroundColor Yellow
$dbPassword = Read-Host "Enter MySQL root password (press Enter if no password)"

if ($dbPassword) {
    $cmd = "mysql -u root -p`"$dbPassword`" < `"$(Get-Location)\database\schema.sql`""
} else {
    $cmd = "mysql -u root < `"$(Get-Location)\database\schema.sql`""
}

try {
    Invoke-Expression $cmd
    Write-Host "✓ Database created successfully" -ForegroundColor Green
} catch {
    Write-Host "✗ Database setup failed: $_" -ForegroundColor Red
}

# .env configuration
Write-Host ""
Write-Host "Configuring environment..." -ForegroundColor Yellow
if (Test-Path ".env") {
    Write-Host ".env file already exists"
} else {
    Copy-Item ".env.example" ".env" -ErrorAction SilentlyContinue
    Write-Host "✓ .env file created" -ForegroundColor Green
}

# Generate security keys
Write-Host ""
Write-Host "Generating security keys..." -ForegroundColor Yellow
$pepper = -join ((0..9) + ('a'..'z') + ('A'..'Z') | Get-Random -Count 32)
$jwtSecret = -join ((0..9) + ('a'..'z') + ('A'..'Z') | Get-Random -Count 32)

Write-Host "PASSWORD_PEPPER=$pepper" | Out-String
Write-Host "JWT_SECRET=$jwtSecret" | Out-String

# Start server
Write-Host ""
Write-Host "Starting PHP development server..." -ForegroundColor Yellow
Write-Host "Server: http://localhost:8000" -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop" -ForegroundColor Yellow
Write-Host ""

& php -S localhost:8000 -t public
