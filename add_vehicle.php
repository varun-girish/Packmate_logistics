<?php
include('header.php');
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $regno = $_POST['regno'];
    $vehicleType = $_POST['vehicle_type'];
    $model = $_POST['model'];
    $capacity = $_POST['capacity'];
    $driverName = $_POST['driver_name'];
    $driverPhone = $_POST['driver_phone'];

    $stmt = $conn->prepare("INSERT INTO vehicles (regno, vehicle_type, model, capacity, driver_name, driver_phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $regno, $vehicleType, $model, $capacity, $driverName, $driverPhone);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>

<h2>Add New Vehicle</h2>
<form action="add_vehicle.php" method="post">
    <div class="form-group">
        <label for="regno">Registration Number</label>
        <input type="text" class="form-control" id="regno" name="regno" required>
    </div>
    <div class="form-group">
        <label for="vehicle_type">Vehicle Type</label>
        <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" required>
    </div>
    <div class="form-group">
        <label for="model">Model</label>
        <input type="text" class="form-control" id="model" name="model" required>
    </div>
    <div class="form-group">
        <label for="capacity">Capacity</label>
        <input type="text" class="form-control" id="capacity" name="capacity" required>
    </div>
    <div class="form-group">
        <label for="driver_name">Driver Name</label>
        <input type="text" class="form-control" id="driver_name" name="driver_name" required>
    </div>
    <div class="form-group">
        <label for="driver_phone">Driver Phone</label>
        <input type="text" class="form-control" id="driver_phone" name="driver_phone" required>
    </div>
    <button type="submit" class="btn btn-success">Add Vehicle</button>
</form>

<?php include('footer.php'); ?>
