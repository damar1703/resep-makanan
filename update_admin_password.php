<?php
include 'db_connection.php';

$new_password = 'admin'; // Set the new password to 'admin'
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password='$hashed_password' WHERE username='admin'";

if ($conn->query($sql) === TRUE) {
    echo "Admin password updated successfully to 'admin'.";
} else {
    echo "Error updating password: " . $conn->error;
}

$conn->close();
?>
