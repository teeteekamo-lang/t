<?php
/**
 * Create User Accounts Table with Verification System
 * This script creates a comprehensive user accounts table with login verification
 */

require_once 'config/database.php';

echo "<h2>Creating User Accounts Table with Verification System</h2>";

try {
    // Initialize database connection
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<p>✅ Database connection established</p>";
    
    // Create user_accounts table with verification features
    $sql = "CREATE TABLE IF NOT EXISTS user_accounts (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        
        -- Basic Information
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20) NULL,
        password VARCHAR(255) NULL,
        
        -- Social Login Integration
        google_id VARCHAR(255) NULL,
        facebook_id VARCHAR(255) NULL,
        avatar VARCHAR(500) NULL,
        
        -- Account Status and Verification
        email_verified TINYINT(1) DEFAULT 0,
        phone_verified TINYINT(1) DEFAULT 0,
        account_status ENUM('pending', 'active', 'suspended', 'deleted') DEFAULT 'pending',
        verification_token VARCHAR(255) NULL,
        verification_expires DATETIME NULL,
        
        -- Login Tracking
        last_login DATETIME NULL,
        login_attempts INT(11) DEFAULT 0,
        last_login_attempt DATETIME NULL,
        account_locked_until DATETIME NULL,
        
        -- Registration Details
        registration_method ENUM('email', 'google', 'facebook', 'admin') DEFAULT 'email',
        registration_ip VARCHAR(45) NULL,
        user_agent TEXT NULL,
        
        -- Security Features
        two_factor_enabled TINYINT(1) DEFAULT 0,
        two_factor_secret VARCHAR(32) NULL,
        password_reset_token VARCHAR(255) NULL,
        password_reset_expires DATETIME NULL,
        
        -- Roles and Permissions
        role ENUM('user', 'admin', 'manager') DEFAULT 'user',
        permissions JSON NULL,
        
        -- Profile Information
        date_of_birth DATE NULL,
        gender ENUM('male', 'female', 'other') NULL,
        address TEXT NULL,
        city VARCHAR(100) NULL,
        country VARCHAR(100) NULL,
        postal_code VARCHAR(20) NULL,
        
        -- Preferences
        timezone VARCHAR(50) DEFAULT 'UTC',
        language VARCHAR(10) DEFAULT 'en',
        email_notifications TINYINT(1) DEFAULT 1,
        sms_notifications TINYINT(1) DEFAULT 0,
        
        -- Timestamps
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at TIMESTAMP NULL,
        
        -- Indexes
        INDEX idx_email (email),
        INDEX idx_google_id (google_id),
        INDEX idx_facebook_id (facebook_id),
        INDEX idx_verification_token (verification_token),
        INDEX idx_account_status (account_status),
        INDEX idx_registration_method (registration_method),
        INDEX idx_created_at (created_at),
        
        -- Constraints
        CONSTRAINT chk_email_verified CHECK (email_verified IN (0, 1)),
        CONSTRAINT chk_phone_verified CHECK (phone_verified IN (0, 1)),
        CONSTRAINT chk_two_factor_enabled CHECK (two_factor_enabled IN (0, 1)),
        CONSTRAINT chk_email_notifications CHECK (email_notifications IN (0, 1)),
        CONSTRAINT chk_sms_notifications CHECK (sms_notifications IN (0, 1))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ User accounts table created successfully</p>";
    } else {
        echo "<p>❌ Error creating user accounts table: " . $db->errorInfo()[2] . "</p>";
    }
    
    // Create login_attempts table for security tracking
    $sql = "CREATE TABLE IF NOT EXISTS login_attempts (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NULL,
        email VARCHAR(100) NOT NULL,
        ip_address VARCHAR(45) NOT NULL,
        user_agent TEXT NULL,
        login_method ENUM('email', 'google', 'facebook') NOT NULL,
        attempt_status ENUM('success', 'failed', 'blocked') NOT NULL,
        failure_reason VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        
        INDEX idx_user_id (user_id),
        INDEX idx_email (email),
        INDEX idx_ip_address (ip_address),
        INDEX idx_created_at (created_at),
        INDEX idx_attempt_status (attempt_status),
        
        FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ Login attempts table created successfully</p>";
    } else {
        echo "<p>❌ Error creating login attempts table: " . $db->errorInfo()[2] . "</p>";
    }
    
    // Create account_verification table for tracking verification processes
    $sql = "CREATE TABLE IF NOT EXISTS account_verification (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        verification_type ENUM('email', 'phone', 'password_reset', 'account_recovery') NOT NULL,
        token VARCHAR(255) NOT NULL UNIQUE,
        expires_at DATETIME NOT NULL,
        is_used TINYINT(1) DEFAULT 0,
        used_at DATETIME NULL,
        ip_address VARCHAR(45) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        
        INDEX idx_user_id (user_id),
        INDEX idx_token (token),
        INDEX idx_verification_type (verification_type),
        INDEX idx_expires_at (expires_at),
        
        FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
        
        CONSTRAINT chk_is_used CHECK (is_used IN (0, 1))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $result = $db->query($sql);
    $sql = "CREATE TABLE IF NOT EXISTS user_sessions (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        session_id VARCHAR(255) NOT NULL UNIQUE,
        ip_address VARCHAR(45) NOT NULL,
        user_agent TEXT NULL,
        is_active TINYINT(1) DEFAULT 1,
        last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        
        INDEX idx_user_id (user_id),
        INDEX idx_session_id (session_id),
        INDEX idx_expires_at (expires_at),
        INDEX idx_is_active (is_active),
        
        FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
        
        CONSTRAINT chk_is_active CHECK (is_active IN (0, 1))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ User sessions table created successfully</p>";
    } else {
        echo "<p>❌ Error creating user sessions table: " . $db->errorInfo()[2] . "</p>";
    }
    
    // Create a view for active users with verification status
    $sql = "CREATE OR REPLACE VIEW active_users AS
        SELECT 
            ua.id,
            ua.fullname,
            ua.email,
            ua.phone,
            ua.avatar,
            ua.email_verified,
            ua.phone_verified,
            ua.account_status,
            ua.role,
            ua.last_login,
            ua.registration_method,
            ua.created_at,
            CASE 
                WHEN ua.email_verified = 1 AND ua.account_status = 'active' THEN 'verified'
                WHEN ua.email_verified = 0 THEN 'pending_verification'
                WHEN ua.account_status = 'pending' THEN 'pending_approval'
                WHEN ua.account_status = 'suspended' THEN 'suspended'
                ELSE 'inactive'
            END as verification_status
        FROM user_accounts ua
        WHERE ua.account_status != 'deleted'";
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ Active users view created successfully</p>";
    } else {
        echo "<p>❌ Error creating active users view: " . $db->errorInfo()[2] . "</p>";
    }
    
    // Create triggers for automatic cleanup
    $sql = "CREATE TRIGGER IF NOT EXISTS cleanup_expired_sessions
        AFTER INSERT ON user_sessions
        FOR EACH ROW
        BEGIN
            DELETE FROM user_sessions 
            WHERE expires_at < NOW() 
            OR (is_active = 0 AND last_activity < DATE_SUB(NOW(), INTERVAL 1 DAY));
        END";
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ Session cleanup trigger created successfully</p>";
    } else {
        echo "<p>⚠️ Session cleanup trigger may already exist or failed: " . $db->errorInfo()[2] . "</p>";
    }
    
    echo "<h3>✅ Database Setup Complete!</h3>";
    echo "<p><strong>Tables Created:</strong></p>";
    echo "<ul>";
    echo "<li>✅ user_accounts - Main user table with verification</li>";
    echo "<li>✅ login_attempts - Track login attempts for security</li>";
    echo "<li>✅ account_verification - Manage verification tokens</li>";
    echo "<li>✅ user_sessions - Active session management</li>";
    echo "</ul>";
    
    echo "<p><strong>Features Included:</strong></p>";
    echo "<ul>";
    echo "<li>🔐 Email and phone verification</li>";
    echo "<li>🔑 Social login integration (Google, Facebook)</li>";
    echo "<li>🛡️ Account status management</li>";
    echo "<li>📊 Login attempt tracking</li>";
    echo "<li>🔒 Session management</li>";
    echo "<li>⏰ Automatic cleanup</li>";
    echo "<li>👥 Role-based permissions</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
    exit;
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    exit;
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2 {
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}
h3 {
    color: #27ae60;
}
p {
    margin: 10px 0;
    padding: 10px;
    border-radius: 5px;
    background: white;
    border-left: 4px solid #667eea;
}
ul {
    background: white;
    padding: 15px;
    border-radius: 5px;
    margin: 10px 0;
}
li {
    margin: 5px 0;
}
</style>
