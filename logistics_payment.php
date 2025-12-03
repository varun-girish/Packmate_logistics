<?php
include('db.php');

session_start();

if (!isset($_GET['order_id']) || !isset($_GET['amount'])) {
    echo "Invalid order ID or amount.";
    exit();
}

$order_id = $_GET['order_id'];
$amount = $_GET['amount'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment_method'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $payment_date = date('Y-m-d H:i:s');

    // Insert payment details
    $stmt = $conn->prepare("INSERT INTO payments (order_id, phone, email, amount, payment_date, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $order_id, $phone, $email, $amount, $payment_date, $payment_method);

    if ($stmt->execute()) {
        // Redirect to confirmation page
        header("Location: logistics_order_confirmation.php?order_id=$order_id");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - PackMate Logistics</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Payment for Order ID: <?php echo htmlspecialchars($order_id); ?></h2>
        <p>Total Amount: ₹<?php echo htmlspecialchars($amount); ?></p>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone" required>
            </div>
            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select class="form-control" id="payment_method" name="payment_method" required>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="paypal">Paypal</option>
                    <option value="net_banking">Net Banking</option>
                    <option value="cash_on_delivery">Cash on Delivery (COD)</option>
                    <option value="UPI">UPI</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Pay Now</button>
        </form>
    </div>
</body>
</html>