<?php
include 'db_connection.php';

// Test admin login
$username = 'admin';
$password = 'admin123'; // Assuming this is the password

$sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        echo "Login successful! Role: " . $row['role'];
    } else {
        echo "Password incorrect.";
    }
} else {
    echo "User not found.";
}

$conn->close();
?>
