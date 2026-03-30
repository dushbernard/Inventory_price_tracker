<?php
include 'includes/db.php';

$username = "admin";
$password = password_hash("12345", PASSWORD_DEFAULT);

$conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");

echo "User created successfully!";

?>