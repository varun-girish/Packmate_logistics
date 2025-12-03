<?php
include('db.php');

if (isset($_GET['id'])) {
    $shipmentId = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM shipments WHERE shipment_id = ?");
    $stmt->bind_param("i", $shipmentId);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
