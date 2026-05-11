<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    // Image handling
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($image != "") {
        move_uploaded_file($tmp, "../assets/images/$image");
    }

    mysqli_query($conn,
        "INSERT INTO products (name, price, description, image)
         VALUES ('$name', '$price', '$desc', '$image')"
    );

    header("Location: view_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product name" required><br><br>

    <input type="number" name="price" placeholder="Price" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="file" name="image" accept="image/*"><br><br>

    <button name="add">Add Product</button>
</form>

</body>
</html>
