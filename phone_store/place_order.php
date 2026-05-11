<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $item) {

    // Ensure numbers
    $price = (int)$item['price'];
    $qty   = (int)$item['qty'];

    $subtotal = $price * $qty;
    $total += $subtotal;

    $items[] = [
        'name'  => $item['name'],
        'qty'   => $qty,
        'price' => $price
    ];
}

// Generate order ID (or use DB insert ID)
$order_id = rand(10000, 99999);

// Save data for success page
$_SESSION['order_items'] = $items;
$_SESSION['order_total'] = $total;
$_SESSION['order_id']    = $order_id;

// OPTIONAL: clear cart
unset($_SESSION['cart']);

header("Location: order_success.php");
exit;
