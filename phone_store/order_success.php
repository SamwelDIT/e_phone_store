<?php
session_start();

if (!isset($_SESSION['order_items'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_SESSION['order_id'];
$items    = $_SESSION['order_items'];
$total    = $_SESSION['order_total'];

$whatsapp_number = "255742767387"; // CHANGE THIS

// Build WhatsApp message
$message = "🛒 *Order Confirmation*\n\n";
$message .= "Order ID: $order_id\n\n";
$message .= "*Products:*\n";

foreach ($items as $item) {
    $message .= "- {$item['name']} (Qty: {$item['qty']}) @ TZS {$item['price']}\n";
}

$message .= "\n*Total Amount:* TZS $total\n\n";
$message .= "Please confirm my order. Thank you!";

$whatsapp_message = urlencode($message);

// Clear order session after use
unset($_SESSION['order_items'], $_SESSION['order_total'], $_SESSION['order_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 text-center">

        <h3 class="text-success">✅ Order Placed Successfully</h3>
        <p><strong>Order ID:</strong> <?= $order_id ?></p>

        <table class="table mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>TZS <?= number_format($item['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h4 class="text-success">Total: TZS <?= number_format($total) ?></h4>

        <a href="https://wa.me/<?= $whatsapp_number ?>?text=<?= $whatsapp_message ?>"
           target="_blank"
           class="btn btn-success btn-lg mt-3">
            📲 Confirm Order on WhatsApp
        </a>

        <a href="index.php" class="btn btn-secondary mt-2">🏠 Back Home</a>

    </div>
</div>

</body>
</html>
