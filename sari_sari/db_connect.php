<?php
$host = "localhost";
$user = "root";     // Default XAMPP username
$pass = "";         // Default XAMPP password is empty
$dbname = "sari_sari_db";

// Create the connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check if it worked
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>