<?php
session_start();
include "includes/db.php";

// Fetch products
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<?php if (isset($_GET['contact']) && $_GET['contact'] == 'success') { ?>
    <div class="alert alert-success text-center m-3">
        ✅ Your message has been sent successfully!
    </div>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Phone Store</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- 🔷 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📱 Phone Store</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">🛒 Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔷 CONTENT -->
<div class="container mt-4">
    <h3 class="mb-4 text-center">Available Phones</h3>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">

                    <!-- IMAGE -->
                    <?php if (!empty($row['image'])) { ?>
                        <img src="assets/images/<?= $row['image'] ?>" class="card-img-top" style="height:180px;object-fit:cover;">
                    <?php } else { ?>
                        <img src="assets/images/no-image.png" class="card-img-top" style="height:180px;object-fit:cover;">
                    <?php } ?>

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title"><?= htmlspecialchars($row['name']) ?></h6>

                        <p class="text-success fw-bold">
                            TZS <?= number_format($row['price']) ?>
                        </p>

                        <p class="small text-muted">
                            <?= htmlspecialchars($row['description']) ?>
                        </p>

                        <a href="add_to_cart.php?id=<?= $row['id'] ?>"
                           class="btn btn-primary mt-auto w-100">
                           <i class="bi bi-cart-plus"></i> Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- 🔷 FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-4">
    &copy; <?= date('Y') ?> Phone Store
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
