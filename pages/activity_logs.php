<?php
include '../includes/db.php';
include '../includes/auth.php';

$result = $conn->query("SELECT * FROM activity_logs ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    echo $row['user']."-" .$row['action']."-" .$row['created_at']."<br>";
}
?>