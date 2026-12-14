<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "library_db";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");