
<?php
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

include '../includes/db.php';
include '../includes/auth.php';

$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM products LIMIT $start, $limit");
$search_param = "%$search%";
$stmt->bind_param('s', $search_param);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="container">
    <?php include '../includes/sidebar.php'?>
    <div class="main">
        <?php include '../includes/header.php'?>
        <h2>Inventory</h2>
        <form method="GET" class="search-bar">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products..." />
            <button type="submit">Search</button>
        </form>
        <div class="table-wrapper">
            <a href="../export_pdf.php" target="_blank" style="display:inline-block; margin-bottom: 10px;">
                <button style="background-color: #27ae60; padding: 9px 14px; border: none; color: #fff; border-radius: 6px; cursor: pointer; width: 8rem;">Export PDF</button>
            </a>
            <table border="1" class="product-table">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>
    
    <?php

    if($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><img src='../uploads/<?php echo $row['image']; ?>' alt='<?php echo $row['product_name']; ?>'></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn-action btn-delete" href='delete_product.php?id=<?php echo $row['id']; ?>' onclick='return confirm("Are you sure you want to delete this product?")'>Delete</a>
            </td>
        </tr>
    <?php
    }
    } else {
        echo "<tr><td colspan='7'>No products found.</td></tr>";
    }

    ?>
</table>
<?php
$total = $conn->query("SELECT COUNT(*) AS total FROM products WHERE product_name LIKE '$search_param'")->fetch_assoc()['total'];
$data = $total -> fetch_assoc();
$pages = ceil($data['$total'] / $limit);

for($i = 1; $i <= $pages; $i++) {
    echo "<a href='view_products.php?page=$i&search=$search'>$i</a> ";
}
?>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
