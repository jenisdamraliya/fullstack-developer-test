<?php
require 'config/db.php';

$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $db";
if (mysqli_query($conn, $sqlCreateDB)) {
    echo "Database '$db' created or already exists.\n";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

mysqli_select_db($conn, $db);

$sqlUsers = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sqlUsers)) {
    echo "Table 'users' ready.\n";
} else {
    die("Error creating users table: " . mysqli_error($conn));
}

$sqlProducts = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    stock INT NOT NULL
)";
if (mysqli_query($conn, $sqlProducts)) {
    echo "Table 'products' ready.\n";
} else {
    die("Error creating products table: " . mysqli_error($conn));
}

// Add new columns if they don't exist
$sqlAddImage = "ALTER TABLE products ADD COLUMN IF NOT EXISTS image VARCHAR(255) NOT NULL";
if (mysqli_query($conn, $sqlAddImage)) {
    echo "Column 'image' added or already exists.\n";
} else {
    echo "Error adding image column: " . mysqli_error($conn) . "\n";
}

$sqlAddDescription = "ALTER TABLE products ADD COLUMN IF NOT EXISTS description TEXT NOT NULL";
if (mysqli_query($conn, $sqlAddDescription)) {
    echo "Column 'description' added or already exists.\n";
} else {
    echo "Error adding description column: " . mysqli_error($conn) . "\n";
}


$email = "admin@test.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sqlCheck = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sqlCheck);

if (mysqli_num_rows($result) === 0) {
    $sqlInsert = "INSERT INTO users (email, password) VALUES ('$email', '$password')";
    mysqli_query($conn, $sqlInsert) or die(mysqli_error($conn));
    echo "Test user created: $email / admin123\n";
} else {
    echo "Test user already exists.\n";
}

echo "Migration complete!";
