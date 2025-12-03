<?php
include('header.php');
include('db.php');



if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    $sql = "SELECT * FROM logistics_orders WHERE order_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pickupAddress = $_POST['pickupAddress'];
        $deliveryAddress = $_POST['deliveryAddress'];
        $distance = $_POST['distance'];
        $weight = $_POST['weight'];
        $shipmentDate = $_POST['shipmentDate'];
        $shipmentType = $_POST['shipmentType'];
        $totalCost = calculateTotalCost($distance, $weight, $shipmentType);

        $sql = "UPDATE logistics_orders SET pickup_address=?, delivery_address=?, distance=?, weight=?, shipment_date=?, shipment_type=?,  total_cost=? WHERE order_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi", $pickupAddress, $deliveryAddress , $distance, $weight, $shipmentDate, $shipmentType, $totalCost, $order_id);

        if ($stmt->execute()) {
            header("Location: manage_logistics_orders.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: manage_logistics_orders.php");
    exit();
}
function calculateTotalCost($distance, $weight, $shipmentType) {
    $distanceRate = 50; // Rate per km
    $weightRate = 30; // Rate per kg

    switch ($shipmentType) {
        case 'express':
            $typeMultiplier = 2500;
            break;
        case 'overnight':
            $typeMultiplier = 5000;
            break;
        case'standard':
            $typeMultiplier = 1000;
    }

    $totalCost = ($distance * $distanceRate) + ($weight * $weightRate) + $typeMultiplier;
    return $totalCost;

}
?>

<h2>Edit Logistics Order</h2>
<form action="" method="post">
    <div class="form-group">  
            <div class="form-group">
              <label for="pickupAddress">Pickup Address</label>
              <input type="text" class="form-control" id="pickupAddress" name="pickupAddress"  value="<?php echo $order['pickup_address']; ?>" required>
            </div>
            <div class="form-group">
              <label for="deliveryAddress">Delivery Address</label>
              <input type="text" class="form-control" id="deliveryAddress" name="deliveryAddress" value="<?php echo $order['delivery_address']; ?>" required>
            </div>
            <div class="form-group">
              <label for="distance">Enter Distance (in km) </label>
              <input type="number" class="form-control" id="distance" name="distance" value="<?php echo $order['distance']; ?>" required>
            </div>
            <div class="form-group">
              <label for="weight">Enter Weight (in kg) </label>
              <input type="number" class="form-control" id="weight" name="weight" value="<?php echo $order['weight']; ?>" required>
            </div>
            <div class="form-group">
              <label for="shipmentDate">Shipment Date</label>
              <input type="date" class="form-control" id="shipmentDate" name="shipmentDate" value="<?php echo $order['shipment_date']; ?> "required>
            </div>
            <div class="form-group">
              <label for="shipmentType">Shipment Type</label>
              <select class="form-control" id="shipmentType" name="shipmentType" value="<?php echo $order['shipment_type']; ?>" required>
                <option value="standard">Standard</option>
                <option value="express">Express</option>
                <option value="overnight">Overnight</option>
              </select>
            </div>
    <button type="submit" class="btn btn-primary">Update Logistics Order</button>
</form>
<p><a href="manage_logistics_orders.php">Back to Manage Logistics Orders</a></p>

<?php include('footer.php'); ?>
