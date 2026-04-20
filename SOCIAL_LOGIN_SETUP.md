# Social Login Setup Guide

## Overview
The resort booking system now supports social login with Google and Facebook accounts, including a verification system for enhanced security.

## ✨ Features Added

### 🔐 **Authentication Methods**
- **Google Sign-In** - Login with Gmail/Google account
- **Facebook Login** - Login with Facebook account
- **Traditional Email/Password** - Existing login method preserved
- **Account Linking** - Link social accounts to existing email accounts

### 🛡️ **Security Features**
- **Verification Modal** - Users must confirm their identity before login
- **Account Information Display** - Shows name, email, and profile picture
- **Session Management** - Secure session handling for all login types
- **Email Verification** - Social accounts automatically verified

### 🎨 **User Experience**
- **Modern UI** - Beautiful social login buttons with hover effects
- **Loading States** - Visual feedback during authentication
- **Error Handling** - User-friendly error messages
- **Responsive Design** - Works on all devices

## 🚀 Setup Instructions

### 1. Update Database
First, run the database update script to add social login support:

```bash
# Access in browser or run via command line
http://localhost/restorts/update_database_social_login.php
```

### 2. Google Sign-In Setup

#### Step 1: Create Google Project
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable **Google+ API** and **Google Identity Platform API**

#### Step 2: Create OAuth 2.0 Credentials
1. Go to **Credentials** → **Create Credentials** → **OAuth 2.0 Client IDs**
2. Select **Web application**
3. Add authorized JavaScript origins:
   - `http://localhost/restorts`
   - `https://yourdomain.com` (production)
4. Add authorized redirect URIs:
   - `http://localhost/restorts/login.php`
   - `https://yourdomain.com/login.php`
5. Copy the **Client ID**

#### Step 3: Configure Google Client ID
Edit `login.php` and replace `YOUR_GOOGLE_CLIENT_ID`:
```html
<meta name="google-signin-client_id" content="your-actual-google-client-id">
```

Also update in `js/script.js`:
```javascript
client_id: 'your-actual-google-client-id'
```

### 3. Facebook Login Setup

#### Step 1: Create Facebook App
1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app: **Website**
3. Add **Facebook Login** product

#### Step 2: Configure App Settings
1. In App Dashboard → **Settings** → **Basic**
2. Add your website URL: `http://localhost/restorts` (development)
3. Add production URL: `https://yourdomain.com` (live)

#### Step 3: Configure Facebook Login
1. Go to **Facebook Login** → **Settings**
2. Add valid OAuth redirect URIs:
   - `http://localhost/restorts/login.php`
   - `https://yourdomain.com/login.php`
3. Copy the **App ID**

#### Step 4: Configure Facebook App ID
Edit `login.php` and replace `YOUR_FACEBOOK_APP_ID`:
```javascript
FB.init({
    appId: 'your-actual-facebook-app-id',
    // ...
});
```

### 4. Test the Integration

1. **Open login page**: `http://localhost/restorts/login.php`
2. **Click "Continue with Google"** - Should open Google sign-in popup
3. **Click "Continue with Facebook"** - Should open Facebook login popup
4. **Verify the modal appears** with user information
5. **Confirm login** - Should redirect to appropriate page

## 📁 Files Modified/Created

### New Files
- `process_social_login.php` - Handles social authentication
- `update_database_social_login.php` - Database update script
- `SOCIAL_LOGIN_SETUP.md` - This setup guide

### Modified Files
- `login.php` - Added social login UI and verification modal
- `js/script.js` - Added social login JavaScript functions
- `css/style.css` - Added social login styling
- `models/User.php` - Added social login methods

## 🗄️ Database Schema Changes

The users table now includes these new columns:
```sql
- google_id VARCHAR(255) NULL          -- Google user ID
- facebook_id VARCHAR(255) NULL        -- Facebook user ID  
- avatar VARCHAR(500) NULL              -- Profile picture URL
- email_verified TINYINT(1) DEFAULT 0 -- Email verification status
- registration_method ENUM(...)         -- How user registered
- last_login DATETIME NULL             -- Last login timestamp
- role ENUM('user', 'admin') DEFAULT 'user' -- User role
```

## 🔧 Configuration Options

### Environment Variables (Production)
```php
// config/google-social.php (create this file)
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID'));
define('FACEBOOK_APP_ID', getenv('FACEBOOK_APP_ID'));
```

### Security Settings
- **HTTPS Required** - Social login requires HTTPS in production
- **Domain Whitelist** - Add your domains to Google/Facebook console
- **API Key Restrictions** - Restrict keys to your domains only

## 🎯 User Flow

### New User Social Login
1. Click social login button
2. Authenticate with Google/Facebook
3. See verification modal with user info
4. Confirm identity
5. Account created automatically
6. Logged in and redirected

### Existing User Social Login
1. Click social login button
2. Authenticate with Google/Facebook
3. See verification modal
4. Confirm identity
5. Logged in and redirected

### Linking Social to Email Account
1. User with email account logs in socially
2. System detects matching email
3. Social account linked to existing account
4. User can login with either method

## 🛠️ Troubleshooting

### Google Sign-In Issues
- **"Google services unavailable"** - Check client ID configuration
- **"Popup blocked"** - Allow popups for your domain
- **"Invalid client"** - Verify authorized JavaScript origins

### Facebook Login Issues
- **"Facebook SDK not loaded"** - Check app ID configuration
- **"OAuth error"** - Verify redirect URIs in Facebook console
- **"App not setup"** - Check Facebook app status

### Database Issues
- **"Column doesn't exist"** - Run database update script
- **"Permission denied"** - Check database user permissions

### General Issues
- **Check browser console** for JavaScript errors
- **Verify HTTPS** in production environments
- **Clear browser cache** after configuration changes

## 🔒 Security Best Practices

### Production Security
1. **Use HTTPS** - Required for social login APIs
2. **Restrict API keys** - Limit to your domains only
3. **Monitor usage** - Check API quotas and usage
4. **Validate data** - Server-side validation of social data
5. **Secure sessions** - Use secure session settings

### Privacy Considerations
- **GDPR Compliance** - Inform users about data collection
- **Data Minimization** - Only request necessary permissions
- **Account Deletion** - Provide option to delete social accounts
- **Data Portability** - Allow users to export their data

## 📱 Mobile Support

The social login system is fully responsive:
- **Touch-friendly buttons** - Optimized for mobile
- **Modal responsive** - Adapts to screen size
- **Fast loading** - Optimized for mobile networks
- **Cross-browser** - Works on all modern browsers

## 🔄 Future Enhancements

### Planned Features
- **Apple Sign-In** - Add Apple ID authentication
- **Microsoft Login** - Add Microsoft account support
- **Two-Factor Auth** - Enhanced security options
- **Social Profile Sync** - Sync profile pictures automatically
- **Login Analytics** - Track login method usage

### Customization Options
- **Custom themes** - Match your brand colors
- **Additional providers** - Add more social platforms
- **Custom fields** - Store additional user data
- **Role management** - Advanced user roles

## 📞 Support

For setup assistance:
1. Check this guide first
2. Review browser console for errors
3. Verify API key configurations
4. Test database connection
5. Contact support if issues persist

---

**Your social login system is now ready!** 🎉

Users can now login with Google, Facebook, or traditional email/password with enhanced security verification.
