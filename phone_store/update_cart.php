<?php
session_start();

$id = $_POST['id'];
$qty = $_POST['qty'];

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] = max(1, $qty);
}

header("Location: cart.php");
exit();
