<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$update_success = false;
$error = "";

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product_result = $stmt->get_result();

if($product_result->num_rows > 0) {
    $product = $product_result->fetch_assoc();
    
    if(isset($_POST['update'])) {
        $new_price = floatval($_POST['price']);
        
        if($new_price > 0) {
            $old_price = $product['price'];
            
            // Update product price
            $update_stmt = $conn->prepare("UPDATE products SET price = ? WHERE id = ?");
            $update_stmt->bind_param('di', $new_price, $id);
            
            if($update_stmt->execute()) {
                // Insert price history
                $history_stmt = $conn->prepare("INSERT INTO price_history (product_id, old_price, new_price) VALUES (?, ?, ?)");
                $history_stmt->bind_param('idd', $id, $old_price, $new_price);
                $history_stmt->execute();
                
                $update_success = true;
                header("Location: view_product.php");
                exit();
            } else {
                $error = "Error updating price: " . $update_stmt->error;
            }
        } else {
            $error = "Price must be greater than 0";
        }
    }
} else {
    $error = "Product not found";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Product Price</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="main">
            <?php include '../includes/header.php'; ?>
            <div class="content">
                <h2>Update Product Price</h2>
                
                <?php if($error) { ?>
                    <p style="color: red;"><?php echo $error; ?></p>
                <?php } ?>
                
                <?php if(!empty($product)) { ?>
                    <form method="POST" action="update_price.php?id=<?php echo $id; ?>">
                        <p><strong>Product:</strong> <?php echo htmlspecialchars($product['product_name']); ?></p>
                        <p><strong>Current Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                        
                        <label for="price">New Price:</label>
                        <input type="number" name="price" step="0.01" placeholder="new price" required>
                        
                        <button type="submit" name="update">Update Price</button>
                    </form>
                <?php } ?>
            </div>
        </div>
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
