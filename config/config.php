<?php
/**
 * Application Configuration
 */

// Site Configuration
define('SITE_NAME', 'Resort Paradise');
define('SITE_URL', 'http://localhost/restorts/');
define('SITE_EMAIL', 'info@resortparadise.com');
define('SITE_PHONE', '+1234567890');

// Database Configuration (backup for setup script)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resort_db');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'resort_session');

// Security Configuration
define('HASH_ALGO', PASSWORD_DEFAULT);
define('MIN_PASSWORD_LENGTH', 6);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// File Upload Configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Pagination Configuration
define('ITEMS_PER_PAGE', 10);

// Email Configuration (for future use)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@example.com');
define('SMTP_PASSWORD', 'your-smtp-password');

// Resort Configuration
define('RESORT_NAME', 'Villa Soledad Resort');
define('RESORT_ADDRESS', 'Brgy. Soledad, San Pablo City, Laguna');
define('RESORT_PHONE', '+63 (917) 123-4567');
define('RESORT_EMAIL', 'bookings@villasoledad.com');
define('RESORT_HOURS', 'Open 24/7');
define('RESORT_LAT', 14.038145);
define('RESORT_LNG', 121.312429);

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Manila');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Include necessary files
require_once __DIR__ . '/database.php';
