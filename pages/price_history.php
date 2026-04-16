
<?php
include '../includes/db.php';
include '../includes/auth.php';

$sql = "SELECT products.product_name,
 price_history.old_price,
 price_history.new_price,
 price_history.changed_at
 FROM price_history
 JOIN products ON price_history.product_id = products.id
 ORDER BY changed_at DESC";

 $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Price History</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="container">
        <?php include '../includes/sidebar.php'?>
        <div class="main">
            <?php include '../includes/header.php'?>
            <div class="content">
                <h2>Price History</h2>
                <table border="1">
                    <tr>
                        <th>Product</th>
                        <th>Old Price</th>
                        <th>New Price</th>
                        <th>Date Changed</th>
                    </tr>
                    <?php
                    while($row = $result->fetch_assoc()){
                        echo"<tr>";
                        echo"<td>".htmlspecialchars($row['product_name'])."</td>";
                        echo"<td>$".number_format($row['old_price'], 2)."</td>";
                        echo"<td>$".number_format($row['new_price'], 2)."</td>";
                        echo"<td>".$row['changed_at']."</td>";
                        echo"</tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
