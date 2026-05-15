<?php
// DATABASE CONNECTION
// This file connects to MySQL using mysqli.
// We include this at the top of every PHP file
// that needs to talk to the datbase.


$host = 'localhost';
$db   = 'job_portal';
$user = 'root';       // default 
$pass = '';           

// mysqli_connect(host, user, password, database)
$conn = mysqli_connect($host, $user, $pass, $db);

// If connection fails, stop everything and show error
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


mysqli_set_charset($conn, 'utf8mb4');
?>
