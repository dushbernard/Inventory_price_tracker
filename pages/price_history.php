<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<?php
include '../includes/db.php';

$sql = "SELECT products.product_name,
 price_history.old_price,
 price_history.new_price,
 price_history.changed_at
 FROM price_history
 JOIN products ON price_history.product_id = products.id
 ORDER BY changed_at DESC";

 $result = $conn->query($sql);
?>
<div class="container">
    <?php include '../includes/sidebar.php'?>
    <div class="main">
        <?php include '../includes/header.php'?>
        <h2>price History</h2>
        <table border="1">
            <tr>
                <th>Product</th>
                <th>Old price</th>
                <th>New price</th>
                <th>Date changed</th>
            </tr>
            <?php
            while($row = $result->fetch_assoc()){
                echo"<tr>";
                echo"<td>".$row['product_name']."</td>";
                echo"<td>".$row['old_price']."</td>";
                echo"<td>".$row['new_price']."</td>";
                echo"<td>".$row['changed_at']."</td>";
                echo"</tr>";
            }
            ?>
        </table>
    </div>
</div>
