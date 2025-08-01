<?php
// Database Configuration
$host = 'localhost';           // Server address
$dbname = 'pratap_computers';  // Your database name
$username = 'root';            // Default XAMPP username
$password = '';                // Default XAMPP password is blank

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Set error reporting mode to Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: echo success (for debugging)
    // echo "✅ Database connected successfully!";
} catch (PDOException $e) {
    // Show error if connection fails
    die("❌ Database Connection Failed: " . $e->getMessage());
}
?>
