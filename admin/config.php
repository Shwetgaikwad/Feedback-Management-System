<?php
// config.php

// Database configuration
$servername = "localhost"; // MySQL server name
$username = "root";        // MySQL username
$password = "";            // MySQL password
$dbname = "ecom"; // MySQL database name

// Create connection
$con = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
