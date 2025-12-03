<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shipmentId = $_POST['shipment_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE shipments SET status = ? WHERE shipment_id = ?");
    $stmt->bind_param("si", $status, $shipmentId);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
