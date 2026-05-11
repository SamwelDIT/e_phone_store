<?php
session_start();
include "includes/db.php";

$id = $_GET['id'];

// Fetch product
$q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$p = mysqli_fetch_assoc($q);

if (!$p) {
    header("Location: index.php");
    exit();
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add or increase quantity
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty']++;
} else {
    $_SESSION['cart'][$id] = [
        'name' => $p['name'],
        'price' => $p['price'],
        'qty' => 1
    ];
}

header("Location: cart.php");
exit();
