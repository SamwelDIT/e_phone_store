<?php
// DB connection
include "includes/db.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO messages (name, email, message)
            VALUES ('$name', '$email', '$message')";

    if (!mysqli_query($conn, $sql)) {
        die("Error saving message: " . mysqli_error($conn));
    }

    // Redirect to home page after success
    header("Location: index.php?contact=success");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Phone Store</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- 🔷 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📱 Phone Store</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
  </div>
</nav>

<!-- 🔷 CONTENT -->
<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4 text-center">📩 Contact Us</h4>

                    <form method="POST" action="contact.php">

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message"
                                      class="form-control"
                                      rows="4" required></textarea>
