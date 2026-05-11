<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        table { width:90%; margin:20px auto; border-collapse:collapse; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#333; color:white; }
        a { text-decoration:none; }
    </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Your Cart</h2>

<?php if (empty($cart)) { ?>
    <p style="text-align:center;">Cart is empty</p>
<?php } else { ?>

<table>
<table class="table table-bordered table-hover text-center">
<thead class="table-dark">
<tr>
  <th>Product</th>
  <th>Price</th>
  <th>Qty</th>
  <th>Total</th>
  <th></th>
</tr>
</thead>

<?php
$grand = 0;
foreach ($cart as $id => $item) {
    $total = $item['price'] * $item['qty'];
    $grand += $total;
?>
<tr>
    <td><?= $item['name'] ?></td>
    <td><?= number_format($item['price']) ?></td>
    <td>
        <form method="POST" action="update_cart.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1">
            <button class="btn btn-sm btn-success">Update</button>
<a class="btn btn-sm btn-danger">Remove</a>

        </form>
    </td>
    <td><?= number_format($total) ?></td>
    <td>
        <a href="remove_cart.php?id=<?= $id ?>"
           onclick="return confirm('Remove item?')">❌</a>
    </td>
</tr>
<?php } ?>

<tr>
    <th colspan="3">Grand Total</th>
    <th><?= number_format($grand) ?></th>
    <th></th>
</tr>

</table>
<a href="checkout.php"
   style="padding:10px;background:green;color:white;text-decoration:none;">
   Proceed to Checkout
</a>

<?php } ?>

<p style="text-align:center;">
    <a href="index.php">⬅ Continue Shopping</a>
</p>

</body>
</html>
