<?php
/**
 * Database Update Script for Social Login Support
 * This script adds the necessary columns to the users table for social login functionality
 */

require_once 'config/database.php';

echo "<h2>Updating Database for Social Login Support</h2>";

try {
    // Initialize database connection
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<p>✅ Database connection established</p>";
    
    // Check if users table exists
    $result = $db->query("SHOW TABLES LIKE 'users'");
    if ($result->rowCount() == 0) {
        echo "<p>❌ Users table does not exist. Please run setup_database.php first.</p>";
        exit;
    }
    
    echo "<p>✅ Users table found</p>";
    
    // Get current table structure
    $columns = $db->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    
    // Add social login columns if they don't exist
    $socialColumns = [
        'google_id' => "VARCHAR(255) NULL",
        'facebook_id' => "VARCHAR(255) NULL", 
        'avatar' => "VARCHAR(500) NULL",
        'email_verified' => "TINYINT(1) DEFAULT 0",
        'registration_method' => "ENUM('email', 'google', 'facebook', 'unknown') DEFAULT 'email'",
        'last_login' => "DATETIME NULL",
        'role' => "ENUM('user', 'admin') DEFAULT 'user'"
    ];
    
    foreach ($socialColumns as $columnName => $columnDefinition) {
        if (!in_array($columnName, $columns)) {
            $sql = "ALTER TABLE users ADD COLUMN $columnName $columnDefinition";
            $db->query($sql);
            echo "<p>✅ Added column: $columnName</p>";
        } else {
            echo "<p>ℹ️ Column $columnName already exists</p>";
        }
    }
    
    // Add indexes for social IDs
    $indexes = [
        'idx_google_id' => 'google_id',
        'idx_facebook_id' => 'facebook_id',
        'idx_email' => 'email'
    ];
    
    foreach ($indexes as $indexName => $column) {
        try {
            $sql = "CREATE INDEX $indexName ON users($column)";
            $db->query($sql);
            echo "<p>✅ Added index: $indexName</p>";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate key name') !== false) {
                echo "<p>ℹ️ Index $indexName already exists</p>";
            } else {
                echo "<p>⚠️ Warning creating index $indexName: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    // Update existing users to have default role
    $sql = "UPDATE users SET role = 'user' WHERE role IS NULL OR role = ''";
    $affected = $db->query($sql);
    echo "<p>✅ Updated " . $affected->rowCount() . " users with default role</p>";
    
    // Set email_verified = 1 for existing users (they already verified via registration)
    $sql = "UPDATE users SET email_verified = 1 WHERE email_verified = 0 AND (google_id IS NULL AND facebook_id IS NULL)";
    $affected = $db->query($sql);
    echo "<p>✅ Marked " . $affected->rowCount() . " existing email users as verified</p>";
    
    echo "<h3>✅ Database update completed successfully!</h3>";
    echo "<p>Your users table now supports social login with Google and Facebook.</p>";
    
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
    max-width: 800px;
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
</style>
