<?php 
include '../includes/db.php';
include '../includes/auth.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();

if (isset($_POST['update_product'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    
    $image = $product['image'];

    if (isset($_FILES['image']['name']) != '') {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image);
    }

    $sql = "UPDATE products
            SET product_name='$name',
            price='$price',
            quantity='$quantity',
            category_id='$category_id',
            image='$image' WHERE id=$id";

    $conn->query($sql);
    header('Location: view_products.php');        
}
?>
<h2>Edit product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>">
    <input type="number" name="price" value="<?php echo $product['price']; ?>">
    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>">
    <input type="file" name="image">

    <button type="submit" name="update">Update Product</button>
</form>