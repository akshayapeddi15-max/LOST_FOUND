<?php
$host = "127.0.0.1";   // localhost
$user = "root";        // default username
$password = "";        // default password (empty in XAMPP)
$database = "lost_found";  // your database name
$port = 3307;          // IMPORTANT (you changed port)

// Create connection
$conn = mysqli_connect($host, $user, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: success message
// echo "Connected successfully";
?>