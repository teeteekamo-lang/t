<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'resort_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $db_name";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db($db_name);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully or already exists<br>";
} else {
    echo "Error creating table 'users': " . $conn->error . "<br>";
}

// Create bookings table
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    booking_type VARCHAR(50) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT(11) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'bookings' created successfully or already exists<br>";
} else {
    echo "Error creating table 'bookings': " . $conn->error . "<br>";
}

// Create reviews table
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    rating INT(11) NOT NULL,
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'reviews' created successfully or already exists<br>";
} else {
    echo "Error creating table 'reviews': " . $conn->error . "<br>";
}

// Create cottages table
$sql = "CREATE TABLE IF NOT EXISTS cottages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    available BOOLEAN DEFAULT TRUE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'cottages' created successfully or already exists<br>";
} else {
    echo "Error creating table 'cottages': " . $conn->error . "<br>";
}

// Create rooms table
$sql = "CREATE TABLE IF NOT EXISTS rooms (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    available BOOLEAN DEFAULT TRUE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'rooms' created successfully or already exists<br>";
} else {
    echo "Error creating table 'rooms': " . $conn->error . "<br>";
}

// Insert sample data for cottages
$sql = "INSERT IGNORE INTO cottages (name, description, capacity, price_per_night, image_url) VALUES
('Family Cottage', 'Spacious cottage perfect for families with children', 6, 1500.00, 'images/cottage1.jpg'),
('Barkada Cottage', 'Ideal for group of friends and team building', 8, 2000.00, 'images/cottage2.jpg'),
('Romantic Cottage', 'Cozy cottage for couples', 2, 800.00, 'images/cottage3.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "Sample cottages data inserted successfully<br>";
} else {
    echo "Error inserting sample cottages data: " . $conn->error . "<br>";
}

// Insert sample data for rooms
$sql = "INSERT IGNORE INTO rooms (name, description, capacity, price_per_night, image_url) VALUES
('Deluxe Room', 'Comfortable room with modern amenities', 2, 1200.00, 'images/room1.jpg'),
('Family Room', 'Large room accommodating up to 4 guests', 4, 1800.00, 'images/room2.jpg'),
('Suite Room', 'Luxurious suite with premium facilities', 2, 2500.00, 'images/room3.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "Sample rooms data inserted successfully<br>";
} else {
    echo "Error inserting sample rooms data: " . $conn->error . "<br>";
}

$conn->close();

echo "<br><strong>Database setup completed!</strong><br>";
echo "<a href='index.html'>Go to Resort Website</a>";
?>
