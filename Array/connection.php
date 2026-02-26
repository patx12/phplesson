<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "journal_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset for proper encoding
$conn->set_charset("utf8mb4");

// Database status (can be used for debugging)
$db_status = [
    'connected' => true,
    'server' => $servername,
    'database' => $dbname,
    'charset' => 'utf8mb4'
];
?>