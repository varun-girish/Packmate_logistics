<?php
include('header.php');
include('db.php');

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    $sql = "DELETE FROM packers_movers_orders WHERE order_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        header("Location: manage_packers_movers_orders.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: manage_packers_movers_orders.php");
    exit();
}
?>
