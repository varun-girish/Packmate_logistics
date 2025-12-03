<?php
include('header.php');
include('db.php');



if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    $sql = "SELECT * FROM packers_movers_orders WHERE order_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $pickup_address = $_POST['pickupAddress'];
      $delivery_address = $_POST['deliveryAddress'];
      $move_date = $_POST['movingDate'];
      $service_type = $_POST['serviceType'];
      $extra_services_array = isset($_POST['extraServices']) ? $_POST['extraServices'] : [];
      $extra_services = implode(",", $extra_services_array); // Convert array to string
      $distance = $_POST['distance'];
      $total_cost = calculateTotalCost($service_type, $extra_services_array, $distance);

        $sql = "UPDATE packers_movers_orders SET pickup_address=?, delivery_address=?, distance=?, move_date=?, service_type=?, extraServices=?,  total_cost=? WHERE order_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi", $pickup_address, $delivery_address , $distance, $move_date, $service_type,$extra_services, $total_cost, $order_id);

        if ($stmt->execute()) {
            header("Location: manage_packers_movers_orders.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: manage_packers_movers_orders.php");
    exit();
}
function calculateTotalCost($service_type, $extra_services, $distance) {
  $baseCosts = [
      '1BHK' => 1000,
      '2BHK' => 2000,
      '3BHK' => 3000,
      '4BHK' => 4000,
      'OFFICE' => 5000
  ];

  $extraServiceCosts = [
      'unpacking' => 500,
      'storage' => 1000,
      'insurance' => 1500
  ];

  $distanceCost = $distance * 10; // Assuming $10 per km

  $total_cost = $baseCosts[$serviceType] + $distanceCost;

  foreach ($extraServices as $service) {
      if (isset($extraServiceCosts[$service])) {
          $total_cost += $extraServiceCosts[$service];
      }
  }

  return $total_cost;
}
?>

<h2>Edit Logistics Order</h2>
<form action="" method="post">
<div class="form-group">
              <label for="pickupAddress">Pickup Address</label>
              <input type="text" class="form-control" id="pickupAddress" name="pickupAddress"   value="<?php echo $order['pickup_address']; ?>"required>
            </div>
            <div class="form-group">
              <label for="deliveryAddress">Delivery Address</label>
              <input type="text" class="form-control" id="deliveryAddress" name="deliveryAddress"   value="<?php echo $order['delivery_address']; ?>" required>
            </div>
            <div class="form-group">
              <label for="distance">Enter Distance (in km)</label>
              <input type="number" class="form-control" id="distance" name="distance"   value="<?php echo $order['distance']; ?>" required>
            </div>
            <div class="form-group">
              <label for="movingDate">Moving Date</label>
              <input type="date" class="form-control" id="movingDate" name="movingDate"   value="<?php echo $order['move_date']; ?> "required>
            </div>
            <div class="form-group">
              <label for="serviceType">Service Type</label>
              <select class="form-control" id="serviceType" name="serviceType"   value="<?php echo $order['service_type']; ?>" required>
                <option value="">Choose...</option>
                <option value="1BHK">1 BHK(Home)</option>
                <option value="2BHK">2 BHK(Home)</option>
                <option value="3BHK">3 BHK(Home)</option>
                <option value="4BHK">4 BHK(Home)</option>
                <option value="OFFICE">Office Shifting</option>
              </select>
            </div>
            <div class="form-group">
              <label for="extraServices">Select Extra Services</label>
              <select class="form-control" id="extraServices" name="extraServices[]"   value="<?php echo $order['extra_service']; ?>"multiple>
                <option value="unpacking">Unpacking</option>
                <option value="storage">Storage</option>
                <option value="insurance">Insurance</option>
              </select>
            </div>
    <button type="submit" class="btn btn-primary">Update Logistics Order</button>
</form>
<p><a href="manage_logistics_orders.php">Back to Manage Logistics Orders</a></p>

<?php include('footer.php'); ?>
