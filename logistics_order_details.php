<?php
include('db.php');

if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Fetch the order details from the database
    $sql = "SELECT * FROM logistics_orders WHERE order_id=?";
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
        <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
        <p><strong>Name:</strong> <?php echo $order['name']; ?></p>
        <p><strong>Customer Phone:</strong> <?php echo $order['phone']; ?></p>
        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
        <p><strong>Pickup Address:</strong> <?php echo $order['pickup_address']; ?></p>
        <p><strong>Delivery Address:</strong> <?php echo $order['delivery_address']; ?></p>
        <p><strong>Distance:</strong> <?php echo $order['distance']; ?> km</p>
        <p><strong>Weight:</strong> <?php echo $order['weight']; ?> kg</p>
        <p><strong>Shipment Date:</strong> <?php echo $order['shipment_date']; ?></p>
        <p><strong>Shipment Type:</strong> <?php echo ucfirst($order['shipment_type']); ?></p>
        <p><strong>Total Cost:</strong> ₹<?php echo $order['total_cost']; ?></p>
        <a href="packmate_logistics.php" class="btn btn-primary">Back to Home</a>
        <a href="logistics_payment.php?order_id=<?php echo $order['order_id']; ?>&amount=<?php echo $order['total_cost']; ?>" class="btn btn-success">Proceed to Pay</a>
    </div>
</body>
</html>
