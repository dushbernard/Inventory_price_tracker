
<?php
include '../includes/db.php';
include '../includes/auth.php';

if(isset($_POST['submit'])) {
    $product_name = trim($_POST['product']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $category_id = intval($_POST['category_id']);
    $image = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
    $target = "../uploads/" . basename($image);

    if($product_name === '' || $price <= 0 || $quantity < 0) {
        echo "Please enter a valid product name, price and quantity.";
    } else {
        // Move uploaded file if image is provided
        if(!empty($image)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        // Insert product with prepared statement
        $stmt = $conn->prepare("INSERT INTO products (product_name, price, quantity, category_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sdisi', $product_name, $price, $quantity, $category_id, $image);
        
        if($stmt->execute()) {
            echo "Product added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>

<?php $categories = $conn->query("SELECT * FROM categories"); ?>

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
                <form method="POST" enctype="multipart/form-data">
        <label for="product_name">Product Name:</label>
        <input type="text" name="product" placeholder="product name required" required><br>

        <label for="price">Price:</label>
        <input type="number" name="price" step="0.01" placeholder="price required" required><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" placeholder="quantity required" required><br>

        <label for="category_id">Category:</label>
        <select name="category_id" required>
            <option value="" disabled selected>Select category</option>
            <?php while($cat = $categories->fetch_assoc()) { ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php } ?>
        </select><br>

        <label for="image">Product Image:</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="submit">Add Product</button>
    </form>
            </div>
        </div>
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>