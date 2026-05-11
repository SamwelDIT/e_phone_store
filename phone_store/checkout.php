<?php
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 70%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #333; color: white; }
        button {
            padding: 10px 15px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>🧾 Checkout</h2>

<table>
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Total</th>
</tr>

<?php foreach ($cart as $item) { ?>
<tr>
    <td><?= $item['name'] ?></td>
    <td><?= number_format($item['price']) ?></td>
    <td><?= $item['qty'] ?></td>
    <td><?= number_format($item['price'] * $item['qty']) ?></td>
</tr>
<?php } ?>

<tr>
    <th colspan="3">Grand Total</th>
    <th>TZS <?= number_format($total) ?></th>
</tr>
</table>

<br>
<form method="POST" action="place_order.php">
    <button>✅ Place Order</button>
</form>

</body>
</html>
