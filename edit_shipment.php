<?php
include('header.php');
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shipmentId = $_POST['shipment_id'];
    $orderId = $_POST['order_id'];
    $orderType = $_POST['order_type'];
    $serviceType = $_POST['service_type'];
    $vehicleDetails = $_POST['vehicle_details'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE shipments SET order_id = ?, order_type = ?, service_type = ?, vehicle_details = ?, status = ? WHERE shipment_id = ?");
    $stmt->bind_param("issssi", $orderId, $orderType, $serviceType, $vehicleDetails, $status, $shipmentId);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    $shipmentId = $_GET['id'];
    $sql = "SELECT * FROM shipments WHERE shipment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $shipmentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $shipment = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
}
?>

<h2>Edit Shipment</h2>
<form action="edit_shipment.php" method="post">
    <input type="hidden" name="shipment_id" value="<?php echo $shipment['shipment_id']; ?>">
    <div class="form-group">
        <label for="order_id">Order ID</label>
        <input type="number" class="form-control" id="order_id" name="order_id" value="<?php echo $shipment['order_id']; ?>" required>
    </div>
    <div class="form-group">
        <label for="order_type">Order Type</label>
        <select class="form-control" id="order_type" name="order_type">
            <option value="inventory" <?php echo $shipment['order_type'] == 'inventory' ? 'selected' : ''; ?>>Inventory</option>
            <option value="logistics" <?php echo $shipment['order_type'] == 'logistics' ? 'selected' : ''; ?>>Logistics</option>
            <option value="packers_movers" <?php echo $shipment['order_type'] == 'packers_movers' ? 'selected' : ''; ?>>Packers & Movers</option>
        </select>
    </div>
    <div class="form-group">
        <label for="service_type">Service Type</label>
        <input type="text" class="form-control" id="service_type" name="service_type" value="<?php echo $shipment['service_type']; ?>" required>
    </div>
    <div class="form-group">
        <label for="vehicle_details">Vehicle Details</label>
        <input type="text" class="form-control" id="vehicle_details" name="vehicle_details" value="<?php echo $shipment['vehicle_details']; ?>" required>
    </div>
    <div class="form-group">
        <label for="status">Status</label>
        <select class="form-control" id="status" name="status">
            <option value="Pending" <?php echo $shipment['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="In Progress" <?php echo $shipment['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
            <option value="Completed" <?php echo $shipment['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update Shipment</button>
</form>

<?php include('footer.php'); ?>
