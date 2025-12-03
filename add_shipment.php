<?php
include('header.php');
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['order_id'];
    $orderType = $_POST['order_type'];
    $serviceType = $_POST['service_type'];
    $vehicleDetails = $_POST['vehicle_details'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO shipments (order_id, order_type, service_type, vehicle_details, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $orderId, $orderType, $serviceType, $vehicleDetails, $status);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<h2>Add New Shipment</h2>
<form action="add_shipment.php" method="post">
    <div class="form-group">
        <label for="order_id">Order ID</label>
        <input type="number" class="form-control" id="order_id" name="order_id" required>
    </div>
    <div class="form-group">
        <label for="order_type">Order Type</label>
        <select class="form-control" id="order_type" name="order_type">
            <option value="inventory">Inventory</option>
            <option value="logistics">Logistics</option>
            <option value="packers_movers">Packers & Movers</option>
        </select>
    </div>
    <div class="form-group">
        <label for="service_type">Service Type</label>
        <input type="text" class="form-control" id="service_type" name="service_type" >
    </div>
    <div class="form-group">
        <label for="vehicle_details">Vehicle Details</label>
        <input type="text" class="form-control" id="vehicle_details" name="vehicle_details" required>
    </div>
    <div class="form-group">
        <label for="status">Status</label>
        <select class="form-control" id="status" name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Add Shipment</button>
</form>

<?php include('footer.php'); ?>
