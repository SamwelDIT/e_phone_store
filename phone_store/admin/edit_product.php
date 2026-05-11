<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

$id = $_GET['id'];

// Fetch product
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

// Update product
if (isset($_POST['update'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);

    // Image update (optional)
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp   = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../assets/images/products/" . $image);

        $sql = "UPDATE products 
                SET name='$name', price='$price', description='$desc', image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE products 
                SET name='$name', price='$price', description='$desc'
                WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: view_products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>✏️ Edit Product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br><br>
    <input type="number" name="price" value="<?php echo $product['price']; ?>" required><br><br>
    <textarea name="description"><?php echo $product['description']; ?></textarea><br><br>
    <input type="file" name="image"><br><br>
    <button name="update">Update Product</button>
</form>

<br>
<a href="view_products.php">⬅ Back</a>

</body>
</html>
