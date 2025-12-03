<?php
include('db.php');

if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Fetch the order details from the database
    $sql = "SELECT * FROM packers_movers_orders WHERE order_id=?";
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
        <p><strong>Distance:</strong> <?php echo htmlspecialchars($order['distance']); ?></p>
        <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
        <p><strong>Moving Date:</strong> <?php echo htmlspecialchars($order['move_date']); ?></p>
        <p><strong>Service Type:</strong> <?php echo htmlspecialchars($order['service_type']); ?></p>
        <p><strong>Extra Services:</strong> <?php echo htmlspecialchars($order['extra_services']); ?></p>
        <p><strong>Total Cost:</strong> ₹<?php echo htmlspecialchars($order['total_cost']); ?></p>
        <a href="packmate_logistics.php" class="btn btn-primary">Back to Home</a>
        <a href="pk_payment.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>&amount=<?php echo htmlspecialchars($order['total_cost']); ?>" class="btn btn-success">Proceed to Pay</a>
    </div>
</body>
</html>
