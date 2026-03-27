<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<?php
include '../includes/db.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result ? $result->fetch_assoc() : null;

if(!$product) {
    echo "Product not found.";
    exit();
}

if(isset($_POST['update'])) {
    $new_price = floatval($_POST['price']);
    $old_price = floatval($product['price']);

    $stmt = $conn->prepare("UPDATE products SET price = ? WHERE id = ?");
    $stmt->bind_param('di', $new_price, $id);
    $stmt->execute();

    $stmt = $conn->prepare("INSERT INTO price_history (product_id, old_price, new_price) VALUES (?, ?, ?)");
    $stmt->bind_param('idd', $id, $old_price, $new_price);
    $stmt->execute();

    header("Location: view_product.php");
    exit;
}
?>
<h2>Update Product Price</h2>

<form method="POST" action="">
    <label for="price">New Price:</label>
    <input type="number" name="price" step="0.01" placeholder="new price" >

    <button type="submit" name="update">Update Price</button>
</form>