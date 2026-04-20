<?php
/**
 * Social Login Test Script
 * This script tests the social login functionality
 */

require_once 'config/database.php';

echo "<h2>Social Login System Test</h2>";

// Test 1: Database Connection
echo "<h3>1. Testing Database Connection</h3>";
try {
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Check if social login columns exist
echo "<h3>2. Checking Database Schema</h3>";
$requiredColumns = ['google_id', 'facebook_id', 'avatar', 'email_verified', 'registration_method', 'last_login', 'role'];
$existingColumns = $db->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);

foreach ($requiredColumns as $column) {
    if (in_array($column, $existingColumns)) {
        echo "<p>✅ Column '$column' exists</p>";
    } else {
        echo "<p>❌ Column '$column' missing - run update_database_social_login.php</p>";
    }
}

// Test 3: Check User Model
echo "<h3>3. Testing User Model</h3>";
try {
    require_once 'models/User.php';
    $user = new User($db);
    echo "<p>✅ User model loaded successfully</p>";
    
    // Test social login methods
    if (method_exists($user, 'getUserBySocialAccount')) {
        echo "<p>✅ getUserBySocialAccount method exists</p>";
    } else {
        echo "<p>❌ getUserBySocialAccount method missing</p>";
    }
    
    if (method_exists($user, 'createSocialUser')) {
        echo "<p>✅ createSocialUser method exists</p>";
    } else {
        echo "<p>❌ createSocialUser method missing</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ User model error: " . $e->getMessage() . "</p>";
}

// Test 4: Check Files Exist
echo "<h3>4. Checking Required Files</h3>";
$requiredFiles = [
    'login.php' => 'Login page',
    'process_social_login.php' => 'Social login processor',
    'js/script.js' => 'JavaScript file',
    'css/style.css' => 'CSS styles',
    'models/User.php' => 'User model'
];

foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<p>✅ $description ($file) exists</p>";
    } else {
        echo "<p>❌ $description ($file) missing</p>";
    }
}

// Test 5: Check JavaScript for syntax errors
echo "<h3>3. Checking JavaScript Syntax</h3>";
$jsFile = 'js/script.js';
if (file_exists($jsFile)) {
    $jsContent = file_get_contents($jsFile);
    
    // Check for PHP code in JS file
    if (strpos($jsContent, '<?php') !== false) {
        echo "<p>❌ PHP code found in JavaScript file - this will cause errors</p>";
    } else {
        echo "<p>✅ No PHP code found in JavaScript file</p>";
    }
    
    // Check for essential functions
    $requiredFunctions = ['handleGoogleSignIn', 'handleFacebookSignIn', 'showVerificationModal', 'confirmVerification'];
    foreach ($requiredFunctions as $function) {
        if (strpos($jsContent, "function $function") !== false) {
            echo "<p>✅ Function $function exists</p>";
        } else {
            echo "<p>❌ Function $function missing</p>";
        }
    }
}

echo "<h3>✅ Test Complete</h3>";
echo "<p>If all tests pass, the social login system should work correctly.</p>";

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
    color: #667eea;
    margin-top: 30px;
}
p {
    margin: 10px 0;
    padding: 10px;
    border-radius: 5px;
    background: white;
    border-left: 4px solid #667eea;
}
</style>
