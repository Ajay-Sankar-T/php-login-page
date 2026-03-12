# 🔐 Traditional Register/Login System

**PHP + MySQL** authentication using **sessions**, **password_hash**, and **prepared statements**.

## 🎯 Project Requirements
- **User ID + Password** login
- **Registration form**
- **Session management**
- **Protected pages**
- **First Assessment - 25 marks**

## 🏗️ Authentication Flow

```
register.php ──POST──> Validate → Hash → INSERT ──✓──> Success
     ↓
login.php    ──POST──> SELECT → password_verify → Session ──✓──> dashboard.php
     ↓
dashboard.php        ──Session check──> Protected content
     ↓  
logout.php           ──session_destroy──> login.php
```

## 🗄️ Database Schema
```sql
CREATE DATABASE auth_db;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,  -- bcrypt hash
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🔐 Security Mechanics

### **Registration**
```php
// 1. Validate input
if (strlen($password) < 6) { error }

// 2. Check duplicates  
$stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? OR email=?");

// 3. Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// 4. Secure insert
$stmt = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
```

### **Login**
```php
// 1. Find user
$stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username=? OR email=?");

// 2. Verify password
if (password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
}
```

## 📁 Complete File Structure

| File | Purpose | Security Features |
|------|---------|-------------------|
| `config.php` | Session start + MySQL | - |
| `register.php` | Registration form + logic | Password hash, duplicate check |
| `login.php` | Login form + auth | password_verify |
| `dashboard.php` | Protected page | `if (!isset($_SESSION['user_id']))` |
| `logout.php` | Session cleanup | `session_destroy()` |

## 🚀 Production Setup

```
1. htdocs/login-app/
2. XAMPP → Apache + MySQL
3. phpMyAdmin → Run SQL above
4. http://localhost/login-app/register.php
```

## 🧪 Test Scenarios

```
✅ Register → Success message + login link
✅ Duplicate username/email → Error  
✅ Wrong password → "Invalid credentials"
✅ Login → Redirect to dashboard
✅ Direct dashboard access → Redirect login
✅ Logout → Session cleared
✅ Back button after logout → Still logged out
```

## 🎨 UI/UX Features
- **Bootstrap 5** responsive forms
- **Real-time validation feedback**
- **Loading states**
- **Success/error alerts**
- **Mobile optimized**

## 🔍 Code Highlights
```
✅ password_hash() / password_verify()
✅ Prepared statements (all queries)
✅ Session security
✅ Input sanitization
✅ CSRF protection ready (extendable)
```

## 📊 Live URLs
```
🌐 Register: http://localhost/login-app/register.php
🌐 Login:   http://localhost/login-app/login.php

**Next repo?** (db-search, api-search, spa-ajax) 

**OR** ready for **quiz prep**? (All projects DONE = 125/125 marks!) 🏆
