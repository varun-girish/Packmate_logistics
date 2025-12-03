<?php
include('header.php');
include('db.php');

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerName = $_POST['customerName'];
    $customerEmail = $_POST['customerEmail'];
    $customerPhone = $_POST['customerPhone'];
    $pickupAddress = $_POST['pickupAddress'];
    $deliveryAddress = $_POST['deliveryAddress'];
    $distance = $_POST['distance'];
    $weight = $_POST['weight'];
    $shipmentDate = $_POST['shipmentDate'];
    $shipmentType = $_POST['shipmentType'];
    $totalCost = calculateTotalCost($distance, $weight, $shipmentType);

    $stmt = $conn->prepare("INSERT INTO logistics_orders (name,phone, email, pickup_address, delivery_address, distance, weight, shipment_date, shipment_type, total_cost) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssddssd",$customerName, $customerPhone, $customerEmail, $pickupAddress, $deliveryAddress, $distance, $weight, $shipmentDate, $shipmentType, $totalCost);


    if ($stmt->execute()) {
      header("Location: manage_lgistics_order.php");
  } else {
      echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>

<h2>Add Inventory Order</h2>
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
              <label for="distance">Enter Distance (in km) </label>
              <input type="number" class="form-control" id="distance" name="distance" placeholder="Distance in kilometers" required>
            </div>
            <div class="form-group">
              <label for="weight">Enter Weight (in kg) </label>
              <input type="number" class="form-control" id="weight" name="weight" placeholder="Weight in kilograms" required>
            </div>
            <div class="form-group">
              <label for="shipmentDate">Shipment Date</label>
              <input type="date" class="form-control" id="shipmentDate" name="shipmentDate" required>
            </div>
            <div class="form-group">
              <label for="shipmentType">Shipment Type</label>
              <select class="form-control" id="shipmentType" name="shipmentType" required>
                <option value="standard">Standard</option>
                <option value="express">Express</option>
                <option value="overnight">Overnight</option>
              </select>
            </div>
    
    <button type="submit" class="btn btn-primary">Add Logistics Order</button>
</form>
<p><a href="manage_logistics_orders.php">Back to Manage Logistics Orders</a></p>

<?php include('footer.php'); ?>
