<?php
include('header.php');
include('db.php');

function calculateTotalCost($serviceType, $extraServices, $distance) {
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

  $totalCost = $baseCosts[$serviceType] + $distanceCost;

  foreach ($extraServices as $service) {
      if (isset($extraServiceCosts[$service])) {
          $totalCost += $extraServiceCosts[$service];
      }
  }

  return $totalCost;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['customerName'];
  $phone = $_POST['customerPhone'];
  $email = $_POST['customerEmail'];
  $pickup_address = $_POST['pickupAddress'];
  $delivery_address = $_POST['deliveryAddress'];
  $move_date = $_POST['movingDate'];
  $service_type = $_POST['serviceType'];
  $extra_services_array = isset($_POST['extraServices']) ? $_POST['extraServices'] : [];
  $extra_services = implode(",", $extra_services_array); // Convert array to string
  $distance = $_POST['distance'];
  
  // Calculate total cost
  $total_cost = calculateTotalCost($service_type, $extra_services_array, $distance);
  
    $stmt = $conn->prepare("INSERT INTO packers_movers_orders (name, phone, email, pickup_address, delivery_address, distance, move_date, service_type, extra_services, total_cost) VALUES (?, ?, ?, ?,?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssd", $name, $phone, $email, $pickup_address, $delivery_address,$distance, $move_date, $service_type, $extra_services, $total_cost);
    
    
    if ($stmt->execute()) {
      header("Location: manage_packers_movers_orders.php");
  } else {
      echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>

<h2>Add Packers and Movers Order</h2>
<form action="" method="post">
    <div class="form-group">  
          <label for="customerName">Name</label>
              <input type="text" class="form-control" id="customerName" name="customerName" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
              <label for="customerEmail">Email</label>
              <input type="email" class="form-control" id="customerEmail" name="customerEmail" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
              <label for="customerPhone">Phone</label>
              <input type="tel" class="form-control" id="customerPhone" name="customerPhone" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
              <label for="pickupAddress">Pickup Address</label>
              <input type="text" class="form-control" id="pickupAddress" name="pickupAddress" placeholder="Enter pickup address" required>
            </div>
            <div class="form-group">
              <label for="deliveryAddress">Delivery Address</label>
              <input type="text" class="form-control" id="deliveryAddress" name="deliveryAddress" placeholder="Enter delivery address" required>
            </div>
            <div class="form-group">
              <label for="distance">Enter Distance (in km)</label>
              <input type="number" class="form-control" id="distance" name="distance" placeholder="Distance in kilometers" required>
            </div>
            <div class="form-group">
              <label for="movingDate">Moving Date</label>
              <input type="date" class="form-control" id="movingDate" name="movingDate" required>
            </div>
            <div class="form-group">
              <label for="serviceType">Service Type</label>
              <select class="form-control" id="serviceType" name="serviceType" required>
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
              <select class="form-control" id="extraServices" name="extraServices[]" multiple>
                <option value="unpacking">Unpacking</option>
                <option value="storage">Storage</option>
                <option value="insurance">Insurance</option>
              </select>
            </div>
    
    <button type="submit" class="btn btn-primary">Add Packers And Movers Order</button>
</form>
<p><a href="manage_packers_movers_orders.php">Back to Manage Packers Ans Movers Orders</a></p>

<?php include('footer.php'); ?>
