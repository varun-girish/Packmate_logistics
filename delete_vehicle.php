<?php
include('db.php');

if (isset($_GET['regno'])) {
    $regno = $_GET['regno'];

    $stmt = $conn->prepare("DELETE FROM vehicles WHERE regno = ?");
    $stmt->bind_param("s", $regno);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid vehicle registration number.";
}
?>
