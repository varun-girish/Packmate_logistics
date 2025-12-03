<?php
include('db.php');

if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Fetch the order details from the database
    $sql = "SELECT * FROM inventory_orders WHERE order_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if ($order) {
        $stmt->close();
        $conn->close();
    } else {
        echo "Invalid order ID.";
        $stmt->close();
        $conn->close();
        exit();
    }
} else {
    echo "Invalid order ID.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - PackMate Logistics</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Order Details</h2>
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['order_id']); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Pickup Address:</strong> <?php echo htmlspecialchars($order['pickup_address']); ?></p>
        <p><strong>Product Description:</strong> <?php echo htmlspecialchars($order['product_description']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($order['location']); ?></p>
        <p><strong>Storage Date:</strong> <?php echo htmlspecialchars($order['storage_date']); ?></p>
        <p><strong>Storage Space:</strong> <?php echo htmlspecialchars($order['storage_space']); ?></p>
        <p><strong>Storage Duration:</strong> <?php echo htmlspecialchars($order['storage_duration']); ?></p>
        <p><strong>Storage Type:</strong> <?php echo htmlspecialchars($order['storage_type']); ?></p>
        <p><strong>Total Cost:</strong> ₹<?php echo htmlspecialchars($order['total_cost']); ?></p>
        <a href="packmate_logistics.php" class="btn btn-primary">Back to Home</a>
        <a href="inventory_payment.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>&amount=<?php echo htmlspecialchars($order['total_cost']); ?>" class="btn btn-success">Proceed to Pay</a>
    </div>
</body>
</html>
