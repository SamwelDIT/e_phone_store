<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Phone Store</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">📱 Phone Store</a>
    <div>
      <a class="btn btn-outline-light btn-sm" href="index.php">Home</a>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-3 text-center">About Us</h3>

                    <p>
                        Welcome to <strong>Phone Store</strong>, your trusted online destination
                        for high-quality smartphones at affordable prices.
                    </p>

                    <p>
                        We specialize in selling the latest Android and iOS devices,
                        ensuring quality, authenticity, and fast delivery.
                    </p>

                    <p>
                        Our mission is to make technology accessible to everyone
                        through reliable service and customer satisfaction.
                    </p>

                    <hr>

                    <p class="text-center text-muted">
                        📍 Dar es Salaam, Tanzania <br>
                        📞 +255 7XX XXX XXX
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    &copy; <?= date('Y') ?> Phone Store
</footer>

</body>
</html>
