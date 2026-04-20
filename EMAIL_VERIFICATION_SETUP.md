# Email Verification Login Setup

## Overview
This system adds two-factor authentication (2FA) to the login process by sending a 6-digit verification code to the user's registered email address.

## Setup Instructions

### 1. Database Setup
Run the migration to add verification columns to the users table:

```
1. Navigate to: http://localhost/restorts/migration_add_verification.php
2. This will add two columns to the users table:
   - verification_code (VARCHAR(6))
   - verification_expiry (DATETIME)
```

### 2. Email Configuration (Important!)
The system uses PHP's built-in `mail()` function. For this to work:

#### On Windows (XAMPP):
1. Edit: `C:\xampp\php\php.ini`
2. Find the `[mail function]` section
3. Uncomment and configure:
   ```
   SMTP = smtp.gmail.com
   smtp_port = 587
   sendmail_from = your-email@gmail.com
   ```
4. Install Sendmail or use a mail relay service

#### Alternative: Use PHPMailer (Recommended)
Install via Composer:
```bash
composer require phpmailer/phpmailer
```

Then modify `api/send_verification_code.php` to use PHPMailer instead of mail().

#### For Production:
- Use proper SMTP credentials
- Set environment variables for sensitive data
- Consider using SendGrid, Mailgun, or AWS SES

### 3. API Endpoints

#### Send Verification Code
**File:** `api/send_verification_code.php`

**Request:**
```json
POST /api/send_verification_code.php
{
  "email_number": "user@example.com OR phone_number",
  "password": "user_password"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Verification code sent to your email",
  "email": "use****om"
}
```

#### Verify Code
**File:** `api/verify_code.php`

**Request:**
```json
POST /api/verify_code.php
{
  "code": "123456"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Email verified successfully",
  "redirect": "index.php"
}
```

## Login Flow

1. User enters email/phone and password
2. System validates credentials
3. If valid, generates 6-digit code and sends to email
4. User sees modal to enter code
5. User enters code (expires in 10 minutes)
6. If valid, user is logged in and redirected to dashboard

## Files Modified/Created

### New Files Created:
- `api/send_verification_code.php` - Handles login and code generation
- `api/verify_code.php` - Verifies the code and completes login
- `migration_add_verification.php` - Database schema migration

### Files Modified:
- `login.php` - Updated form to use new API and added verification modal

## Security Features

✅ 6-digit verification codes
✅ 10-minute code expiration
✅ Secure password verification using bcrypt
✅ Session-based authentication
✅ CSRF protection ready
✅ Email masking in UI

## Testing

### Test Credentials:
Use an existing user account from your database with:
- Valid email address
- Correct password

### Manual Testing Steps:
1. Visit http://localhost/restorts/login.php
2. Enter email/phone and password
3. Click "Login"
4. Check email for verification code
5. Enter code in modal
6. System redirects to index.php

## Troubleshooting

### Emails not being sent:
- Check PHP mail configuration in php.ini
- Verify `sendmail_from` is set to a valid email
- Check server firewall/port access
- Review PHP error logs in XAMPP

### Verification expires too quickly:
- Modify expiry time in `api/send_verification_code.php` (currently 10 minutes)
- Change this line: `$code_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));`

### Database errors:
- Run migration file again: `migration_add_verification.php`
- Verify wp_users table exists with correct name
- Check database user has ALTER TABLE permissions

## Future Enhancements

- [ ] Resend code button (rate-limited)
- [ ] SMS verification as alternative
- [ ] Remember device option (30 days)
- [ ] Backup codes for account recovery
- [ ] Audit logging for login attempts
- [ ] Integration with 2FA apps (Google Authenticator, Authy)

## Security Notes

⚠️ For production deployment:
- Use HTTPS only
- Store API keys in environment variables
- Implement rate limiting on verification attempts
- Add IP-based security checks
- Enable email verification confirmation
- Consider additional security questions
- Log all login attempts
- Set up alerts for suspicious activity
