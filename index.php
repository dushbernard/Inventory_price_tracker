<?php
include 'includes/auth.php';
include 'includes/db.php';

$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_quantity = $conn->query("SELECT SUM(quantity) as total FROM products")->fetch_assoc()['total'];
$total_value = $conn->query("SELECT SUM(quantity * price) as total FROM products")->fetch_assoc()['total'];

?>
<?php

$chart = $conn->query("
SELECT categories.name, COUNT(products.id) as total_quantity
 FROM products
 LEFT JOIN categories ON products.category_id = categories.id
 GROUP BY categories.name
");
$labels = [];
$data = [];

while ($row = $chart->fetch_assoc()) {
    $labels[] = $row['name'];
    $data[] = $row['total_quantity'];
}
?>
<?php
$low_stock = $conn->query("SELECT * FROM products WHERE quantity < 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Inventory Dashboard</title>
    <link rel="stylesheet" href="assets/login.css">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<canvas id="inventoryChart"></canvas>
        /*const ctx = document.getElementById('categoryChart');

        new Chart(ctx, {
            type:'bar',
            data:{
                labels:<?php echo json_encode($labels);?>,
                datasets:[{
                    label:'Products per Category',
                    data:<?php echo json_encode($data);?>,
                    backgroundColor:'rgba(75, 192, 192, 0.2)',
                    borderColor:'rgba(75, 192, 192, 1)',
                    borderWidth:1
                }]
            }
        });*/

<script>

const data = {
labels: ['Products','Categories','Low Stock'],
datasets: [{
label: 'Inventory Statistics',
data: [10,5,2]
}]
};

new Chart(document.getElementById('inventoryChart'),{
type:'bar',
data:data
});

    </script>
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <?php include 'includes/header.php'; ?>
            <div class="content">
                <h2>Inventory & Price Tracker</h2>
                <p>Select an option from sidebar to manage products.</p>
                <div class="cards">
                    <div class="dashboard-grid">
                        <div class="card">
                            <h3>Total Products</h3>
                            <p><?php echo $total_products; ?></p>
                        </div><br>
                        <div class="card">
                            <h3>Total Quantity</h3>
                            <p><?php echo $total_quantity; ?></p>
                        </div><br>
                        <div class="card">
                            <h3>Total Inventory Value</h3>
                            <p>$<?php echo number_format($total_value, 2); ?></p>
                        </div><br>
                    </div>
                    <div class="card">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <div class="card">
                        <h3>Low Stock Alerts</h3>
                        <?php if($low_stock->num_rows > 0) { ?>
                            <ul>
                                <?php while($row = $low_stock->fetch_assoc()) { ?>
                                    <li style="color: red;">
                                        <?php echo $row['product_name']; ?> (<?php echo $row['quantity']; ?> left)
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } else { ?>
                            <p>No low stock products.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>

</body>
</html>