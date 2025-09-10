<?php
echo "Today is " . date("l, F j, Y") . "<br>"; // Added closing quote and semicolon, corrected date format

$servername = "localhost";
$username = "root";
$password = "postgres"; // Note: 'postgres' is typically a PostgreSQL user/password, adjust if your MariaDB root user has this password.
$dbname = "strath";

$conn = new mysqli($servername, $username, $password, $dbname); // Added semicolon

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); // Added semicolon and error message
}

echo "Connected successfully to the database!"; // Optional: Confirmation message

// Your database operations would go here
?>