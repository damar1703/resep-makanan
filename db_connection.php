<?php
$servername = "localhost";
$username = "root"; // Default for Laragon
$password = ""; // Default for Laragon
$dbname = "resep_makanan";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>