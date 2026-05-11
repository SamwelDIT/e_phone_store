<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

// Stats
$total_orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM orders")
)['total'];

$total_sales = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total) sales FROM orders WHERE status='Delivered'")
)['sales'];

$pending_orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) pending FROM orders WHERE status='Pending'")
)['pending'];

$delivered_orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) delivered FROM orders WHERE status='Delivered'")
)['delivered'];

$latest_orders = mysqli_query($conn,
    "SELECT orders.id, users.name, orders.total, orders.status
     FROM orders 
     JOIN users ON orders.user_id = users.id
     ORDER BY orders.created_at DESC 
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- 🔷 ADMIN NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">⚙️ Admin Panel</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">🏠 Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="view_products.php">📦 Products</a></li>
        <li class="nav-item"><a class="nav-link" href="add_product.php">➕ Add Product</a></li>
        <li class="nav-item"><a class="nav-link" href="orders.php">🧾 Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="users.php">👥 Users</a></li>
      </ul>

      <a href="../logout.php" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- 🔷 CONTENT -->
<div class="container-fluid mt-4">

    <h4 class="mb-4">📊 Dashboard Overview</h4>

    <!-- 🔢 STATS CARDS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Total Orders</h6>
                    <h3><?= $total_orders ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Total Sales (TZS)</h6>
                    <h3 class="text-success">
                        <?= number_format($total_sales ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Pending Orders</h6>
                    <h3 class="text-warning"><?= $pending_orders ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Delivered Orders</h6>
                    <h3 class="text-primary"><?= $delivered_orders ?></h3>
                </div>
            </div>
        </div>

    </div>

    <!-- 🕒 LATEST ORDERS -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            🕒 Latest Orders
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($latest_orders)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>TZS <?= number_format($row['total']) ?></td>
                        <td>
                            <span class="badge 
                                <?= $row['status']=='Delivered' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="order_details.php?order_id=<?= $row['id'] ?>"
                               class="btn btn-sm btn-primary">
                               View
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
