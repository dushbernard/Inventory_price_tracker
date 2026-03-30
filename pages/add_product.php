<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<?php
include '../includes/db.php';

if(isset($_POST['submit'])) {
    $product_name = trim($_POST['product']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);

    if($product_name === '' || $price <= 0 || $quantity < 0) {
        echo "Please enter a valid product name, price and quantity.";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (product_name, price, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param('sdi', $product_name, $price, $quantity);
        $stmt->execute();

        echo "Product added successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add product</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="main">
            <?php include '../includes/header.php'; ?>
            <div class="content">
                <h2>Add product</h2>
                <form method="POST">
        <label for="product_name">Product Name:</label>
        <input type="text" name="product" placeholder="product name required" required>

        <label for="price">Price:</label>
        <input type="number" name="price" step="0.01" placeholder="price required" required>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" placeholder="quantity required" required>

        <button type="submit" name="submit">Add Product</button>
    </form>
            </div>
        </div>
    </div>
</body>
</html>