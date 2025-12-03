<?php
// packers_movers_order_process.php

$host = 'localhost';
$db = 'packmate_logistics';
$user = 'root'; // replace with your database username
$pass = ''; // replace with your database password

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Calculate total cost based on service type, extra services, and distance
function calculateTotalCost($serviceType, $extraService, $distance) {
    $baseCosts = [
        '1bhk' => 5000,
        '2bhk' => 10000,
        '3bhk' => 15000,
        '4bhk' => 20000,
        'office' => 15000
    ];

    $extraServiceCosts = [
        'unpacking' => 1500,
        'storage' => 3000,
        'insurance' => 2500,
        'none' => 0
    ];

    $distanceCost = $distance * 15; // Assuming ₹15 per km

    $totalCost = $baseCosts[strtolower($serviceType)] + $distanceCost;

    if (isset($extraServiceCosts[$extraService])) {
        $totalCost += $extraServiceCosts[$extraService];
    }
    

    return $totalCost;
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO packers_movers_orders (name, phone, email, pickup_address, delivery_address, distance, move_date, service_type, extra_services, total_cost) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssssd", $name, $phone, $email, $pickup_address, $delivery_address, $distance, $move_date, $service_type, $extra_services, $total_cost);

// Set parameters and execute
$name = $_POST['customerName'];
$phone = $_POST['customerPhone'];
$email = $_POST['customerEmail'];
$pickup_address = $_POST['pickupAddress'];
$delivery_address = $_POST['deliveryAddress'];
$move_date = $_POST['movingDate'];
$service_type = strtolower($_POST['serviceType']); // Ensure service type is lowercase
$extra_services = $_POST['extraServices']; // Single value
$distance = $_POST['distance'];

// Calculate total cost
$total_cost = calculateTotalCost($service_type, $extra_services, $distance);

if ($stmt->execute()) {
    $orderId = $stmt->insert_id; // Capture the last inserted order ID
    header("Location: packers_movers_order_details.php?order_id=$orderId");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
