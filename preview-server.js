const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = 8000;
const PUBLIC_DIR = path.join(__dirname, 'public');

// Simple in-memory storage for demo
const users = {
  'admin@example.com': {
    id: 1,
    email: 'admin@example.com',
    firstname: 'Admin',
    lastname: 'User',
    role: 'Admin',
    two_factor_enabled: false,
    password_hash: '$2y$12$demo.hash' // Simulated bcrypt
  }
};

const sessions = {};
const csrfTokens = {};

function generateToken() {
  return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
}

function getMimeType(filePath) {
  const ext = path.extname(filePath).toLowerCase();
  const mimeTypes = {
    '.html': 'text/html; charset=utf-8',
    '.js': 'text/javascript; charset=utf-8',
    '.css': 'text/css; charset=utf-8',
    '.json': 'application/json',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.gif': 'image/gif',
    '.svg': 'image/svg+xml'
  };
  return mimeTypes[ext] || 'text/plain';
}

const apiRoutes = {
  '/api/csrf-token.php': (req, res) => {
    const token = generateToken();
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ token }));
  },

  '/api/register.php': (req, res) => {
    if (req.method !== 'POST') {
      res.writeHead(405, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ status: 'error', message: 'Method not allowed' }));
      return;
    }
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const data = JSON.parse(body);
        if (users[data.email]) {
          res.writeHead(400, { 'Content-Type': 'application/json' });
          res.end(JSON.stringify({ status: 'error', message: 'Email already registered' }));
        } else {
          users[data.email] = {
            id: Object.keys(users).length + 1,
            email: data.email,
            firstname: data.firstname,
            lastname: data.lastname,
            role: 'User',
            two_factor_enabled: false
          };
          res.writeHead(200, { 'Content-Type': 'application/json' });
          res.end(JSON.stringify({ status: 'success', message: 'User registered successfully', user: { email: data.email, firstname: data.firstname } }));
        }
      } catch (e) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ status: 'error', message: 'Invalid request' }));
      }
    });
  },

  '/api/login.php': (req, res) => {
    if (req.method !== 'POST') {
      res.writeHead(405, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ status: 'error', message: 'Method not allowed' }));
      return;
    }
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const data = JSON.parse(body);
        if (users[data.email] && (data.password === 'Admin@12345' || data.password === 'Test@123')) {
          const sessionId = generateToken();
          sessions[sessionId] = {
            user_id: users[data.email].id,
            email: data.email,
            firstname: users[data.email].firstname,
            lastname: users[data.email].lastname,
            role: users[data.email].role
          };
          res.writeHead(200, { 'Content-Type': 'application/json', 'Set-Cookie': `PHPSESSID=${sessionId}; Path=/; HttpOnly` });
          res.end(JSON.stringify({ status: 'success', message: 'Login successful', user: sessions[sessionId] }));
        } else {
          res.writeHead(401, { 'Content-Type': 'application/json' });
          res.end(JSON.stringify({ status: 'error', message: 'Invalid credentials' }));
        }
      } catch (e) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ status: 'error', message: 'Invalid request' }));
      }
    });
  },

  '/api/profile.php': (req, res) => {
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({
      status: 'success',
      user: {
        id: 1,
        email: 'user@example.com',
        firstname: 'John',
        lastname: 'Doe',
        role: 'User',
        two_factor_enabled: false,
        last_login: new Date().toISOString(),
        created_at: '2024-01-01T00:00:00Z'
      }
    }));
  },

  '/api/logout.php': (req, res) => {
    res.writeHead(200, { 'Content-Type': 'application/json', 'Set-Cookie': 'PHPSESSID=; Path=/; Max-Age=0' });
    res.end(JSON.stringify({ status: 'success', message: 'Logged out successfully' }));
  },

  '/api/forgot-password.php': (req, res) => {
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ status: 'success', message: 'Password reset email sent' }));
  },

  '/api/admin/users.php': (req, res) => {
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({
      status: 'success',
      users: Object.values(users),
      total: Object.keys(users).length,
      page: 1,
      limit: 10
    }));
  }
};

const server = http.createServer((req, res) => {
  // CORS headers
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type');

  if (req.method === 'OPTIONS') {
    res.writeHead(200);
    res.end();
    return;
  }

  // API routes
  if (apiRoutes[req.url]) {
    apiRoutes[req.url](req, res);
    return;
  }

  // Static files
  let filePath = path.join(PUBLIC_DIR, req.url === '/' ? 'index.php' : req.url);

  // Serve setup guides from root
  if (req.url.includes('setup-guide') || req.url.includes('docker')) {
    const guideFile = req.url === '/setup-guide' ? 'SETUP_GUIDE.md' : 'DOCKER_QUICKSTART.md';
    const guidePath = path.join(__dirname, guideFile);
    fs.readFile(guidePath, (err, data) => {
      if (err) {
        res.writeHead(404);
        res.end('<h1>Guide not found</h1>');
        return;
      }
      res.writeHead(200, { 'Content-Type': 'text/markdown' });
      res.end(data);
    });
    return;
  }

  // For .php files, serve as HTML (demo mode)
  if (filePath.endsWith('.php')) {
    filePath = filePath.replace('.php', '.html');
    // If .html doesn't exist, serve PHP as-is for index.php
    if (!fs.existsSync(filePath)) {
      filePath = filePath.replace('.html', '.php');
      // For index.php, generate HTML version
      if (filePath.endsWith('index.php')) {
        res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
        res.end(`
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
                <li><a href="login.html">Login</a></li>
                <li><a href="register.html">Register</a></li>
            </ul>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <h2>Enterprise-Grade Authentication</h2>
                <p>Secure, scalable, and robust user authentication system with advanced security features</p>
                <div class="hero-buttons">
                    <a href="login.html" class="btn btn-primary">Login</a>
                    <a href="register.html" class="btn btn-secondary">Register</a>
                </div>
            </div>
        </section>

        <section class="features">
            <h3>Key Features</h3>
            <div class="features-grid">
                <div class="feature-card">
                    <h4>🔒 Secure Authentication</h4>
                    <p>bcrypt password hashing with pepper</p>
                </div>
                <div class="feature-card">
                    <h4>📱 Multi-Factor Authentication</h4>
                    <p>Email-based OTP verification</p>
                </div>
                <div class="feature-card">
                    <h4>👥 Role-Based Access Control</h4>
                    <p>User, Moderator, and Admin roles</p>
                </div>
                <div class="feature-card">
                    <h4>🛡️ CSRF Protection</h4>
                    <p>Token-based request verification</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>`);
        return;
      }
    }
  }

  fs.readFile(filePath, (err, data) => {
    if (err) {
      res.writeHead(404, { 'Content-Type': 'text/html' });
      res.end('<h1>404 - File Not Found</h1>');
      return;
    }

    res.writeHead(200, { 'Content-Type': getMimeType(filePath) });
    res.end(data);
  });
});

server.listen(PORT, () => {
  console.log(`\n✅ Preview Server Running`);
  console.log(`📍 Open: http://localhost:${PORT}`);
  console.log(`\n📝 Test Credentials:`);
  console.log(`   Email: admin@example.com`);
  console.log(`   Password: Admin@12345`);
  console.log(`\n⚠️  This is a preview server with mock APIs for demonstration`);
  console.log(`    Full authentication requires PHP and MySQL\n`);
});
