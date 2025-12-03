<?php
include('db.php');
require 'vendor/autoload.php'; // Ensure PHPMailer is included

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['order_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $amount = $_POST['amount'];
    $paymentMethod = $_POST['payment_method'];

    $stmt = $conn->prepare("INSERT INTO payments (order_id, phone, email, amount, payment_method) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $orderId, $phone, $email, $amount, $paymentMethod);

    if ($stmt->execute()) {
        sendConfirmationEmail($email, $orderId, $amount, $paymentMethod);
        header("Location: order_confirmation.php?order_id=$orderId");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}

function sendConfirmationEmail($email, $orderId, $amount, $paymentMethod) {
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Set the SMTP server to send through
        $mail->SMTPAuth = true;
        $mail->Username = 'packmatelogistics@gmail.com'; // SMTP username
        $mail->Password = 'yourpassword'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom('packmatelogistics@gmail.com', 'PackMate Logistics');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Payment Confirmation';
        $mail->Body    = "Thank you for your payment.<br>Order ID: $orderId<br>Amount: ₹$amount<br>Payment Method: $paymentMethod";

        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>