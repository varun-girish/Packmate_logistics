<?php
include('header.php');
include('db.php');

function calculateTotalCost($storage_space, $storage_duration, $storage_type) {
    $storageSpaceRate = 100; // Rate per unit space
    $storageDurationRate = 700; // Rate per unit duration

    switch ($storage_type) {
        case 'regular':
            $typeMultiplier = 100;
            break;
        case 'cold storage':
            $typeMultiplier = 2000;
            break;
        case 'hazardous materials':
            $typeMultiplier = 5000;
            break;
        default:
            $typeMultiplier = 0;
    }

    $totalCost = ($storage_space * $storageSpaceRate) + ($storage_duration * $storageDurationRate) + $typeMultiplier;
    return $totalCost;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pickup_address = $_POST['pickup_address'];
    $location = $_POST['location'];
    $product_description = $_POST['product_description'];
    $storage_space = $_POST['storage_space'];
    $storage_duration= $_POST['storage_duration'];
    $storage_date = $_POST['storage_date'];
    $storage_type = $_POST['storageType'];
    $total_cost = calculateTotalCost($storage_space, $storage_duration, $storage_type);

    $sql = "INSERT INTO inventory_orders (name, email, phone, pickup_address, location, product_description, storage_space, storage_duration, storage_date, storage_type, total_cost) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssd", $name, $email, $phone, $pickup_address, $location, $product_description, $storage_space, $storage_duration, $storage_date, $storage_type, $total_cost);

    if ($stmt->execute()) {
        header("Location: manage_inventory_order.php");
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
        <label for="name">Name:</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>    
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="phone">Phone NO:</label>
        <input type="number" class="form-control" id="phone" name="phone" required>
    </div>
    <div class="form-group">
        <label for="location">Location:</label>
        <input type="text" class="form-control" id="location" name="location" required>
    </div>
    <div class="form-group">
        <label for="pickup_address">Pickup Address:</label>
        <input type="text" class="form-control" id="pickup_address" name="pickup_address" required>
    </div>
    <div class="form-group">
        <label for="product_description">Product Description:</label>
        <input type="text" class="form-control" id="product_description" name="product_description" required>
    </div>
    <div class="form-group">
        <label for="storage_space">Storage Space (in feet):</label>
        <input type="number" class="form-control" id="storage_space" name="storage_space" required>
    </div>
    <div class="form-group">
        <label for="storage_duration">Storage Duration (in Week):</label>
        <input type="number" class="form-control" id="storage_duration" name="storage_duration" required>
    </div>
    <div class="form-group">
        <label for="storage_date">Storage Date:</label>
        <input type="date" class="form-control" id="storage_date" name="storage_date" required>
    </div>
    <div class="form-group">
        <label for="storageType">Storage Type</label>
        <select class="form-control" id="storageType" name="storageType" required>
            <option value="regular">Regular</option>
            <option value="cold storage">Cold Storage</option>
            <option value="hazardous materials">Hazardous Materials</option>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Add Inventory Order</button>
</form>
<p><a href="manage_inventory_order.php">Back to Manage Inventory Orders</a></p>

<?php include('footer.php'); ?>
