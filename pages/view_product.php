<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<?php
include '../includes/db.php';

$result = $conn->query("SELECT * FROM products");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="content">
    <?php include '../includes/sidebar.php'?>
    <div class="main">
        <?php include '../includes/header.php'?>
        <h2>Inventory</h2>
        <table border ="1">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>
    
    <?php

    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['product_name'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['quantity'] . "</td>";
        echo "<td>
            <a href='update_product.php?id=" . $row['id'] . "' style='color: blue; text-decoration: underline; padding: 5px 10px;'>Update</a> 
            <a href='delete_product.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this product?\")' style='color: red; text-decoration: underline; padding: 5px 10px;'>Delete</a></td>";
        echo "</tr>";
    }

    ?>
</table>
    </div>
</div>
</body>
</html>
