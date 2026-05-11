<?php
$page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">⚙ Admin</a>

    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <a class="nav-link <?= $page=='dashboard.php'?'active':'' ?>" href="dashboard.php">Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $page=='view_products.php'?'active':'' ?>" href="view_products.php">Products</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $page=='orders.php'?'active':'' ?>" href="orders.php">Orders</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-warning" href="../logout.php">Logout</a>
      </li>
      <li class="nav-item">
    <a class="nav-link" href="messages.php">📩 Messages</a>
</li>

    </ul>
  </div>
</nav>

<div class="container mt-4">
