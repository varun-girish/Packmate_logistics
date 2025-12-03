<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php'; // Make sure the database connection file is included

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
        $orderId = $stmt->insert_id; // Capture the last inserted order ID
        header("Location: logistics_order_details.php?order_id=$orderId");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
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
