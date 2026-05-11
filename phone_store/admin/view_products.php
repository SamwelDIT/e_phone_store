<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// Fetch categories
$cats = mysqli_query($conn, "SELECT * FROM categories");

// Build query
$sql = "
SELECT products.*, categories.name AS category
FROM products
LEFT JOIN categories ON products.category_id = categories.id
WHERE 1
";

if ($search != '') {
    $sql .= " AND products.name LIKE '%$search%'";
}

if ($category != '') {
    $sql .= " AND category_id = '$category'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <style>
        table { width:95%; margin:20px auto; border-collapse:collapse; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#222; color:white; }
        form { margin:20px; }
    </style>
</head>
<body>

<h2 style="margin:20px;">📦 Products</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search product"
           value="<?= htmlspecialchars($search) ?>">

    <select name="category">
        <option value="">All Categories</option>
        <?php while ($c = mysqli_fetch_assoc($cats)) { ?>
            <option value="<?= $c['id'] ?>"
                <?= $category==$c['id']?'selected':'' ?>>
                <?= $c['name'] ?>
            </option>
        <?php } ?>
    </select>

    <button>Search</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price (TZS)</th>
    <th>Action</th>
</tr>

<?php while ($p = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['name'] ?></td>
    <td><?= $p['category'] ?? '—' ?></td>
    <td><?= number_format($p['price']) ?></td>
    <td>
        <a href="edit_product.php?id=<?= $p['id'] ?>">✏ Edit</a> |
        <a href="delete_product.php?id=<?= $p['id'] ?>"
           onclick="return confirm('Delete product?')">❌ Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
