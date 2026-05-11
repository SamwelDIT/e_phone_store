<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

if (!isset($_GET['order_id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Order info
$order_sql = "
    SELECT orders.*, users.name, users.email
    FROM orders
    JOIN users ON orders.user_id = users.id
    WHERE orders.id = $order_id
";
$order_result = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_result);

// Order items
$items_sql = "
    SELECT products.name, products.price, order_items.quantity
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $order_id
";
$items = mysqli_query($conn, $items_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; }
        .box {
            background:#fff;
            padding:20px;
            margin:20px;
            border-radius:5px;
        }
        table {
            width:100%;
            border-collapse: collapse;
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
    </style>
</head>

<body>

<h2 style="margin:20px;">📦 Order Details</h2>

<div class="box">
    <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
    <p><strong>Customer:</strong> <?php echo $order['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
    <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
    <p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>
</div>

<div class="box">
    <h3>Ordered Products</h3>

    <table>
        <tr>
            <th>Product</th>
            <th>Price (TZS)</th>
            <th>Quantity</th>
            <th>Subtotal (TZS)</th>
        </tr>

        <?php
        $grand_total = 0;
        while ($row = mysqli_fetch_assoc($items)) {
            $subtotal = $row['price'] * $row['quantity'];
            $grand_total += $subtotal;

            echo "<tr>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".number_format($row['price'])."</td>";
            echo "<td>".$row['quantity']."</td>";
            echo "<td>".number_format($subtotal)."</td>";
            echo "</tr>";
        }
        ?>
        <tr>
            <th colspan="3">Grand Total</th>
            <th><?php echo number_format($grand_total); ?></th>
        </tr>
    </table>
</div>

<a style="margin:20px; display:inline-block;" href="orders.php">⬅ Back to Orders</a>

</body>
</html>
