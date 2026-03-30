<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}
?>

<?php
include '../includes/db.php';

$id = $_POST['id'];
$new_price = floatval($_POST['price']);

$result = $conn->query("SELECT * FROM products WHERE id = $id");
$row = $result->fetch_assoc();
$old_price = $row['price'];

$conn->query("UPDATE products SET price = $new_price WHERE id = $id");

$conn->query("INSERT INTO price_history (product_id, old_price, new_price)
 VALUES ($id, $old_price, $new_price)");

    header("Location: view_product.php");
    exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <h2>Update Product Price</h2>

<form method="POST" action="update_price.php">
    <label for="price">New Price:</label>
    <input type="number" name="price" step="0.01" placeholder="new price" >

    <button type="submit" name="update">Update Price</button>
</form>
</body>
</html>
