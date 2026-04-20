<?php
/**
 * Database Migration - Add Email Verification Columns
 * Run this once to update the users table
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'resort_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to add verification columns if they don't exist
$alterQueries = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS verification_code VARCHAR(6) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS verification_expiry DATETIME DEFAULT NULL"
];

foreach ($alterQueries as $query) {
    if ($conn->query($query) === TRUE) {
        echo "Column added/verified successfully<br>";
    } else {
        echo "Error: " . $conn->error . "<br>";
    }
}

// Verify the table structure
$result = $conn->query("DESCRIBE users");
echo "<h3>Current Users Table Structure:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>
