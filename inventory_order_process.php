<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php'; // Make sure the database connection file is included

    $customerName = $_POST['customerName'];
    $customerEmail = $_POST['customerEmail'];
    $customerPhone = $_POST['customerPhone'];
    $pickupAddress = $_POST['pickupAddress'];
    $prefferedLocation = $_POST['prefferedLocation'];
    $productDetails = $_POST['productDetails'];
    $storageDate = $_POST['storageDate'];
    $storageSpace = $_POST['storageSpace'];
    $storageDuration = $_POST['storageDuration'];
    $storageType = $_POST['storageType'];
    $totalCost = calculateTotalCost($storageSpace, $storageDuration, $storageType);

    $stmt = $conn->prepare("INSERT INTO inventory_orders (name, phone, email, pickup_address, product_description, location, storage_date, storage_space, storage_duration, storage_type, total_cost) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssiisd", $customerName, $customerPhone, $customerEmail, $pickupAddress, $productDetails, $prefferedLocation, $storageDate, $storageSpace, $storageDuration, $storageType, $totalCost);

    if ($stmt->execute()) {
        $orderId = $stmt->insert_id; // Capture the last inserted order ID
        header("Location: inventory_order_details.php?order_id=$orderId");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}

function calculateTotalCost($storageSpace, $storageDuration, $storageType) {
    $storageSpaceRate = 100; // Rate per unit space
    $storageDurationRate = 700; // Rate per unit duration

    switch ($storageType) {
        case 'regular':
            $typeMultiplier = 100;
            break;
        case 'cold storage':
            $typeMultiplier = 2000;
            break;
        case 'hazardous material':
            $typeMultiplier = 5000;
            break;
        default:
            $typeMultiplier = 0;
    }

    $totalCost = ($storageSpace * $storageSpaceRate) + ($storageDuration * $storageDurationRate) + $typeMultiplier;
    return $totalCost;
}
?>
