<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hopestream_db";

// Establishing connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Checking connection with a professional message
if (!$conn) {
    die("Critical Error: Unable to connect to the database system. " . mysqli_connect_error());
}
?>