<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

// Update status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $update = "UPDATE orders SET status='$status' WHERE id=$order_id";
    mysqli_query($conn, $update);
}

// Fetch orders
$sql = "
    SELECT orders.*, users.name 
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; }
        h2 { margin:20px; }
        table {
            width:95%;
            margin:20px auto;
            border-collapse: collapse;
            background:#fff;
        }
        th, td {
            border:1px solid #ccc;
            padding:10px;
            text-align:center;
        }
        th {
            background:#222;
            color:#fff;
        }
        select, button {
            padding:6px;
        }
        button {
            background:#28a745;
            color:#fff;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }
        button:hover {
            background:#218838;
        }
        a {
            padding:6px 10px;
            background:#007bff;
            color:white;
            border-radius:4px;
            text-decoration:none;
        }
    </style>
</head>

<body>

<h2>📦 Orders Management</h2>

<table>
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Total (TZS)</th>
    <th>Status</th>
    <th>Change Status</th>
    <th>Date</th>
    <th>Details</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= number_format($row['total']) ?></td>
    <td><strong><?= $row['status'] ?></strong></td>

    <td>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
            <select name="status">
                <option <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option <?= $row['status']=='Processing'?'selected':'' ?>>Processing</option>
                <option <?= $row['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                <option <?= $row['status']=='Delivered'?'selected':'' ?>>Delivered</option>
            </select>
            <button name="update_status">Update</button>
        </form>
    </td>

    <td><?= $row['created_at'] ?></td>

    <td>
        <a href="order_details.php?order_id=<?= $row['id'] ?>">👁 View</a>
    </td>
</tr>
<?php } ?>

</table>

<a style="margin-left:20px;" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
