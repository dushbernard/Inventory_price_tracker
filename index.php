<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Inventory Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <?php include 'includes/header.php'; ?>
            <div class="content">
                <h2>Inentory & Price Tracker</h2>
                <p>Select an option from sidebar to manage products.</p>
            </div>
        </div>
    </div>

</body>
</html>