# User Accounts with Verification System Setup Guide

## Overview
A comprehensive user accounts system with email verification, social login integration, and security features has been created to replace the basic user management.

## ✨ New Features

### 🔐 **Advanced Authentication**
- **Email verification** - Users must verify email before login
- **Social login** - Google and Facebook integration
- **Account status management** - pending, active, suspended, deleted
- **Two-factor authentication ready** - Framework for 2FA implementation

### 🛡️ **Security Features**
- **Login attempt tracking** - Monitor all login attempts
- **Account locking** - Auto-lock after failed attempts
- **Session management** - Secure session handling
- **IP tracking** - Track login sources
- **Password security** - Secure password hashing

### 📊 **User Management**
- **Role-based access** - user, admin, manager roles
- **Profile management** - Complete user profiles
- **Verification tokens** - Secure token-based verification
- **Account recovery** - Password reset functionality

## 🗄️ Database Schema

### Main Tables Created

#### `user_accounts` - Primary User Table
```sql
- Basic Info: id, fullname, email, phone, password
- Social Integration: google_id, facebook_id, avatar
- Verification: email_verified, phone_verified, verification_token
- Status: account_status, last_login, login_attempts
- Security: account_locked_until, two_factor_enabled
- Registration: registration_method, registration_ip, user_agent
- Profile: date_of_birth, gender, address, city, country
- Preferences: timezone, language, notifications
- Timestamps: created_at, updated_at, deleted_at
```

#### `login_attempts` - Security Tracking
```sql
- user_id, email, ip_address, user_agent
- login_method: email, google, facebook
- attempt_status: success, failed, blocked
- failure_reason, created_at
```

#### `account_verification` - Verification Management
```sql
- user_id, verification_type, token, expires_at
- is_used, used_at, ip_address, created_at
```

#### `user_sessions` - Session Management
```sql
- user_id, session_id, ip_address, user_agent
- is_active, last_activity, expires_at, created_at
```

#### `active_users` - Convenient View
```sql
- Combined user data with verification status
- Easy queries for active/verified users
```

## 🚀 Setup Instructions

### 1. Create Database Tables
Run the table creation script:

```bash
http://localhost/restorts/create_user_accounts_table.php
```

This will create:
- ✅ user_accounts table with all verification features
- ✅ login_attempts table for security tracking
- ✅ account_verification table for token management
- ✅ user_sessions table for session management
- ✅ active_users view for easy queries
- ✅ Automatic cleanup triggers

### 2. Update Application Files

#### Replace User Model References
```php
// Old way
require_once 'models/User.php';
$user = new User();

// New way
require_once 'models/UserAccount.php';
$userAccount = new UserAccount();
```

#### Update Login Processing
```php
// Old login
$result = $user->login($email, $password);

// New login with verification
$result = $userAccount->authenticate($email, $password);
```

#### Update Registration
```php
// Old registration
$result = $user->register($fullname, $email, $phone, $password);

// New registration with verification
$userData = [
    'fullname' => $fullname,
    'email' => $email,
    'phone' => $phone,
    'password' => $password,
    'registration_method' => 'email'
];
$result = $userAccount->createAccount($userData);
```

### 3. Update Social Login
```php
// Google authentication
$result = $userAccount->authenticateSocial('google', $googleId, $googleUserData);

// Facebook authentication
$result = $userAccount->authenticateSocial('facebook', $facebookId, $facebookUserData);
```

### 4. Email Verification Flow

#### Registration Flow
1. User registers → Account created with `pending` status
2. Verification email sent with secure token
3. User clicks verification link → Account becomes `active`
4. User can now login

#### Verification Page
- URL: `verify_email.php?token={verification_token}`
- Handles token validation and account activation
- Shows success/error messages with helpful UI

## 📧 Email Verification Setup

### Email Configuration
Update the `sendVerificationEmail()` method in `UserAccount.php`:

```php
private function sendVerificationEmail($email, $token) {
    $verificationUrl = "http://yourdomain.com/verify_email.php?token=" . $token;
    
    $subject = "Verify Your Resort Account";
    $message = "
        <h2>Welcome to Resort!</h2>
        <p>Thank you for registering. Please click the link below to verify your email:</p>
        <p><a href='{$verificationUrl}' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Email</a></p>
        <p>This link expires in 24 hours.</p>
        <p>If you didn't register, please ignore this email.</p>
    ";
    
    // Use your preferred email service (PHPMailer, SendGrid, etc.)
    return $this->sendEmail($email, $subject, $message);
}
```

## 🔒 Security Features

### Account Locking
- **5 failed attempts** → Account locked for 30 minutes
- **IP tracking** → Monitor suspicious login attempts
- **Session management** → Secure session handling
- **Automatic cleanup** → Remove expired sessions

### Verification Tokens
- **Secure tokens** → 32-byte random tokens
- **Expiration** → 24-hour token validity
- **Single use** → Tokens marked as used after verification
- **Rate limiting** → Prevent token abuse

### Login Monitoring
```php
// Get recent login attempts
$recentAttempts = $userAccount->getRecentLoginAttempts($email, '1 hour');

// Check account status
$status = $userAccount->getAccountStatus($userId);

// Active sessions
$sessions = $userAccount->getActiveSessions($userId);
```

## 🎯 User Status Management

### Account Statuses
- **pending** → New registration, awaiting verification
- **active** → Verified and can login
- **suspended** → Admin suspended, cannot login
- **deleted** → Soft deleted, can be restored

### Verification Status
- **verified** → Email verified, account active
- **pending_verification** → Email not yet verified
- **pending_approval** → Awaiting admin approval
- **suspended** → Account suspended

## 📱 Integration Points

### Update Login Form
```php
// process_login.php
require_once 'models/UserAccount.php';
$userAccount = new UserAccount();

$result = $userAccount->authenticate($_POST['email'], $_POST['password']);

if ($result['success']) {
    // Login successful
    $_SESSION['user_id'] = $result['user']['id'];
    $_SESSION['user_name'] = $result['user']['fullname'];
    $_SESSION['user_role'] = $result['user']['role'];
    header('Location: dashboard.php');
} else {
    // Login failed
    $error = $result['message'];
    if (isset($result['requires_verification'])) {
        header('Location: verification_required.php');
    }
}
```

### Update Registration Form
```php
// process_signup.php
require_once 'models/UserAccount.php';
$userAccount = new UserAccount();

$userData = [
    'fullname' => $_POST['fullname'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'password' => $_POST['password'],
    'registration_method' => 'email'
];

$result = $userAccount->createAccount($userData);

if ($result['success']) {
    // Registration successful, verification email sent
    header('Location: registration_success.php');
} else {
    // Registration failed
    $error = $result['message'];
}
```

## 🔧 Configuration Options

### Security Settings
```php
// In config/security.php
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', '30 minutes');
define('VERIFICATION_TOKEN_EXPIRY', '24 hours');
define('SESSION_DURATION', '24 hours');
```

### Email Settings
```php
// In config/email.php
define('SMTP_HOST', 'your-smtp-server.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@domain.com');
define('SMTP_PASSWORD', 'your-app-password');
```

## 📊 Monitoring and Analytics

### Track User Activity
```php
// Get user statistics
$totalUsers = $userAccount->getTotalUsers();
$activeUsers = $userAccount->getActiveUsersCount();
$recentRegistrations = $userAccount->getRecentRegistrations(7); // Last 7 days
$loginAttempts = $userAccount->getLoginAttemptsStats(24); // Last 24 hours
```

### Security Monitoring
```php
// Suspicious activity detection
$suspiciousLogins = $userAccount->getSuspiciousLogins();
$blockedIPs = $userAccount->getBlockedIPs();
$lockedAccounts = $userAccount->getLockedAccounts();
```

## 🚨 Troubleshooting

### Common Issues

#### Verification Email Not Received
- Check spam/junk folders
- Verify email configuration
- Check SMTP settings
- Test email sending functionality

#### Account Locked
- Wait for lockout period to expire
- Contact administrator for manual unlock
- Check for suspicious activity

#### Social Login Issues
- Verify API keys are correct
- Check redirect URIs in developer consoles
- Ensure HTTPS is configured (required for production)

### Debug Mode
Enable debug logging:
```php
// In UserAccount.php constructor
if (defined('DEBUG_MODE') && DEBUG_MODE) {
    error_log("UserAccount Debug: " . print_r($data, true));
}
```

## 🔄 Migration from Old System

### Data Migration Script
```php
// migrate_users.php
require_once 'models/User.php';
require_once 'models/UserAccount.php';

$oldUser = new User();
$newUserAccount = new UserAccount();

// Get all old users
$oldUsers = $oldUser->getAllUsers();

foreach ($oldUsers as $oldUserData) {
    $newUserData = [
        'fullname' => $oldUserData['fullname'],
        'email' => $oldUserData['email'],
        'phone' => $oldUserData['phone'],
        'password' => $oldUserData['password'], // Will be re-hashed
        'email_verified' => 1, // Existing users are verified
        'account_status' => 'active',
        'registration_method' => 'email',
        'role' => $oldUserData['role'] ?? 'user'
    ];
    
    $newUserAccount->createAccount($newUserData);
}
```

## 🎯 Next Steps

1. **Run database setup** → Create all tables and views
2. **Configure email** → Set up SMTP for verification emails
3. **Update forms** → Modify login/registration to use new model
4. **Test verification** → Verify email flow works correctly
5. **Update social login** → Integrate with new authentication
6. **Monitor security** → Set up login monitoring
7. **Add 2FA** → Implement two-factor authentication (optional)

---

**Your comprehensive user accounts system with verification is now ready!** 🎉

This provides enterprise-grade security, verification, and user management for your resort booking system.
