# API Documentation - Secure Authentication System

## 📋 API Overview

All API endpoints return JSON responses with the following structure:

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { /* response data */ }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "data": null
}
```

## 🔑 Authentication & CSRF

### Get CSRF Token
**Endpoint:** `GET /api/csrf-token.php`

**Description:** Retrieve CSRF token for authenticated requests

**Response:**
```json
{
  "success": true,
  "message": "CSRF token generated",
  "data": {
    "token": "hex_token_string"
  }
}
```

**Usage:**
```javascript
const response = await fetch('api/csrf-token.php');
const data = await response.json();
const csrfToken = data.data.token;
```

---

## 👤 User Endpoints

### Register User
**Endpoint:** `POST /api/register.php`

**Required Fields:**
- `firstname` (string) - User's first name
- `lastname` (string) - User's last name
- `email` (string) - Valid email address
- `password` (string) - Password (8+ chars, uppercase, lowercase, number, special char)
- `csrf_token` (string) - CSRF token

**Response:**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "userId": 1
  }
}
```

**Example:**
```javascript
const formData = new FormData();
formData.append('firstname', 'John');
formData.append('lastname', 'Doe');
formData.append('email', 'john@example.com');
formData.append('password', 'SecurePass@123');
formData.append('csrf_token', csrfToken);

const response = await fetch('api/register.php', {
  method: 'POST',
  body: formData,
  credentials: 'include'
});
```

---

### Login User
**Endpoint:** `POST /api/login.php`

**Required Fields:**
- `email` (string) - User email
- `password` (string) - User password
- `csrf_token` (string) - CSRF token

**Response (without 2FA):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "id": 1,
    "email": "user@example.com",
    "firstname": "John",
    "lastname": "Doe",
    "role": "user"
  }
}
```

**Response (with 2FA required):**
```json
{
  "success": true,
  "message": "OTP sent to email",
  "data": {
    "mfa_required": true
  }
}
```

**Status Codes:**
- 200 - Login successful
- 401 - Invalid credentials
- 400 - Missing fields

---

### Verify OTP
**Endpoint:** `POST /api/verify-otp.php`

**Required Fields:**
- `otp` (string) - 6-digit OTP code
- `csrf_token` (string) - CSRF token

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "id": 1,
    "email": "user@example.com",
    "firstname": "John",
    "lastname": "Doe",
    "role": "user"
  }
}
```

**Example:**
```javascript
const response = await fetch('api/verify-otp.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/x-www-form-urlencoded'
  },
  body: `otp=123456&csrf_token=${csrfToken}`,
  credentials: 'include'
});
```

---

### Get User Profile
**Endpoint:** `GET /api/profile.php`

**Authentication:** Required (session)

**Response:**
```json
{
  "success": true,
  "message": "User profile retrieved",
  "data": {
    "id": 1,
    "email": "user@example.com",
    "firstname": "John",
    "lastname": "Doe",
    "role": "user",
    "two_factor_enabled": false,
    "account_status": "active",
    "permissions": ["user.view", "user.edit"]
  }
}
```

---

### Logout User
**Endpoint:** `POST /api/logout.php`

**Required Fields:**
- `csrf_token` (string) - CSRF token

**Authentication:** Required (session)

**Response:**
```json
{
  "success": true,
  "message": "Logout successful",
  "data": null
}
```

---

## 🔐 Password Endpoints

### Request Password Reset
**Endpoint:** `POST /api/forgot-password.php`

**Required Fields:**
- `email` (string) - User email
- `csrf_token` (string) - CSRF token

**Response:** (Always returns success for security)
```json
{
  "success": true,
  "message": "If email exists, reset link will be sent",
  "data": null
}
```

**Note:** Email should contain reset link like:
```
https://yourdomain.com/public/reset-password.html?token=reset_token_here
```

---

### Reset Password
**Endpoint:** `POST /api/reset-password.php`

**Required Fields:**
- `token` (string) - Password reset token
- `password` (string) - New password
- `confirm_password` (string) - Password confirmation
- `csrf_token` (string) - CSRF token

**Response:**
```json
{
  "success": true,
  "message": "Password updated successfully",
  "data": null
}
```

**Example:**
```javascript
const formData = new FormData();
formData.append('token', resetToken);
formData.append('password', 'NewSecurePass@456');
formData.append('confirm_password', 'NewSecurePass@456');
formData.append('csrf_token', csrfToken);

const response = await fetch('api/reset-password.php', {
  method: 'POST',
  body: formData
});
```

---

### Change Password
**Endpoint:** `POST /api/change-password.php`

**Required Fields:**
- `password` (string) - New password
- `csrf_token` (string) - CSRF token

**Authentication:** Required (session)

**Response:**
```json
{
  "success": true,
  "message": "Password updated successfully",
  "data": null
}
```

---

## 🔑 Two-Factor Authentication Endpoints

### Enable 2FA
**Endpoint:** `POST /api/enable-2fa.php`

**Required Fields:**
- `csrf_token` (string) - CSRF token

**Authentication:** Required (session)

**Response:**
```json
{
  "success": true,
  "message": "2FA enabled successfully",
  "data": null
}
```

---

### Disable 2FA
**Endpoint:** `POST /api/disable-2fa.php`

**Required Fields:**
- `csrf_token` (string) - CSRF token

**Authentication:** Required (session)

**Response:**
```json
{
  "success": true,
  "message": "2FA disabled successfully",
  "data": null
}
```

---

## 👥 Admin Endpoints

### List All Users
**Endpoint:** `GET /api/admin/users.php`

**Query Parameters:**
- `page` (integer, optional) - Page number (default: 1)

**Authentication:** Required (session, admin permission)

**Response:**
```json
{
  "success": true,
  "message": "Users retrieved",
  "data": {
    "users": [
      {
        "id": 1,
        "email": "user@example.com",
        "firstname": "John",
        "lastname": "Doe",
        "role": "user",
        "account_status": "active",
        "created_at": "2024-01-01 10:00:00"
      }
    ],
    "total": 50,
    "page": 1,
    "limit": 10
  }
}
```

**Permission Required:** `admin.manage_users`

---

### Change User Role
**Endpoint:** `POST /api/admin/change-role.php`

**Required Fields:**
- `user_id` (integer) - Target user ID
- `role` (string) - New role (user, moderator, admin)
- `csrf_token` (string) - CSRF token

**Authentication:** Required (session, admin permission)

**Response:**
```json
{
  "success": true,
  "message": "User role updated",
  "data": null
}
```

**Permission Required:** `admin.manage_users`

**Example:**
```javascript
const formData = new FormData();
formData.append('user_id', 5);
formData.append('role', 'moderator');
formData.append('csrf_token', csrfToken);

const response = await fetch('api/admin/change-role.php', {
  method: 'POST',
  body: formData,
  credentials: 'include'
});
```

---

## 📊 Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created (new resource) |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden (CSRF or permission denied) |
| 404 | Not Found |
| 405 | Method Not Allowed |
| 500 | Server Error |

---

## 🔒 Security Headers

All endpoints include:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`

---

## 🧪 Example: Complete Authentication Flow

```javascript
// 1. Get CSRF token
const tokenResponse = await fetch('api/csrf-token.php');
const tokenData = await tokenResponse.json();
const csrfToken = tokenData.data.token;

// 2. Register user
const registerData = new FormData();
registerData.append('firstname', 'John');
registerData.append('lastname', 'Doe');
registerData.append('email', 'john@example.com');
registerData.append('password', 'SecurePass@123');
registerData.append('csrf_token', csrfToken);

const registerResponse = await fetch('api/register.php', {
  method: 'POST',
  body: registerData,
  credentials: 'include'
});
const registerResult = await registerResponse.json();

// 3. Login
const loginData = new FormData();
loginData.append('email', 'john@example.com');
loginData.append('password', 'SecurePass@123');
loginData.append('csrf_token', csrfToken);

const loginResponse = await fetch('api/login.php', {
  method: 'POST',
  body: loginData,
  credentials: 'include'
});
const loginResult = await loginResponse.json();

if (loginResult.data?.mfa_required) {
  // 4. Verify OTP (if 2FA enabled)
  const otpData = new FormData();
  otpData.append('otp', '123456');
  otpData.append('csrf_token', csrfToken);
  
  const otpResponse = await fetch('api/verify-otp.php', {
    method: 'POST',
    body: otpData,
    credentials: 'include'
  });
}

// 5. Get profile
const profileResponse = await fetch('api/profile.php', {
  credentials: 'include'
});
const profileData = await profileResponse.json();
```

---

## 🐛 Error Handling

Always check `response.ok` or the `success` field:

```javascript
const response = await fetch('api/login.php', {
  method: 'POST',
  body: formData,
  credentials: 'include'
});

const data = await response.json();

if (!data.success) {
  console.error('Error:', data.message);
  // Handle error
} else {
  console.log('Success:', data.data);
  // Handle success
}
```

---

**API Version:** 1.0.0  
**Last Updated:** June 2026  
**Status:** Production Ready ✅
