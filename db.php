<?php
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = ""; // leave blank unless you set one in msql
$dbname = "auth_db";  //database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
