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

    $stmt = $conn->prepare("UPDATE vehicles SET vehicle_type = ?, model = ?, capacity = ?, driver_name = ?, driver_phone = ? WHERE regno = ?");
    $stmt->bind_param("ssssss", $vehicleType, $model, $capacity, $driverName, $driverPhone, $regno);

    if ($stmt->execute()) {
        header("Location: manage_shipments.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    $regno = $_GET['regno'];
    $sql = "SELECT * FROM vehicles WHERE regno = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $regno);
    $stmt->execute();
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
}
?>

<h2>Edit Vehicle</h2>
<form action="edit_vehicle.php" method="post">
    <input type="hidden" name="regno" value="<?php echo $vehicle['regno']; ?>">
    <div class="form-group">
        <label for="vehicle_type">Vehicle Type</label>
        <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" value="<?php echo $vehicle['vehicle_type']; ?>" required>
    </div>
    <div class="form-group">
        <label for="model">Model</label>
        <input type="text" class="form-control" id="model" name="model" value="<?php echo $vehicle['model']; ?>" required>
    </div>
    <div class="form-group">
        <label for="capacity">Capacity</label>
        <input type="text" class="form-control" id="capacity" name="capacity" value="<?php echo $vehicle['capacity']; ?>" required>
    </div>
    <div class="form-group">
        <label for="driver_name">Driver Name</label>
        <input type="text" class="form-control" id="driver_name" name="driver_name" value="<?php echo $vehicle['driver_name']; ?>" required>
    </div>
    <div class="form-group">
        <label for="driver_phone">Driver Phone</label>
        <input type="text" class="form-control" id="driver_phone" name="driver_phone" value="<?php echo $vehicle['driver_phone']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update Vehicle</button>
</form>

<?php include('footer.php'); ?>
