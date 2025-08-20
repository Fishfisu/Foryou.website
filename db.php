<?php
// db.php
$servername = "localhost";
$username = "root";         // Default for XAMPP is usually "root"
$password = "";             // Default is empty for XAMPP
$database = "final1";       // Your database name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

