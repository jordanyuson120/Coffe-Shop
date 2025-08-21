<?php 
// Database connection
$servername = "localhost"; // or your host
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "coffee_lover"; // the name of the database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>