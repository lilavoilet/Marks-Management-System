<?php
// Database connection file

$host = "localhost";
$user = "root";
$password = "";
$db = "university_db";

$conn = new mysqli($host, $user, $password, $db);

// Stop execution if connection fails
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
?>