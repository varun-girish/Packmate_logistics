<?php
include('header.php');
include('db.php');



if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    $sql = "SELECT * FROM inventory_orders WHERE order_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pickup_address = $_POST['pickup_address'];
        $storage_date = $_POST['storage_date'];
        $location = $_POST['location'];
        $storage_space = $_POST['storage_space'];
        $storage_duration = $_POST['storage_duration'];
        $storage_type = $_POST['storage_type'];
        $total_cost = calculateTotalCost($storage_space, $storage_duration, $storage_type);

        $sql = "UPDATE inventory_orders SET pickup_address=?, storage_date=?, location=?, storage_space=?, storage_duration=?, storage_type=?,  total_cost=? WHERE order_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi", $pickup_address, $storage_date, $location, $storage_space, $storage_duration, $storage_type, $total_cost, $order_id);

        if ($stmt->execute()) {
            header("Location: manage_inventory_order.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: manage_inventory_order.php");
    exit();
}
function calculateTotalCost($storage_space, $storage_duration, $storage_type) {
    $storageSpaceRate = 100; // Rate per unit space
    $storageDurationRate = 700; // Rate per unit duration

    switch ($storage_type) {
        case 'cold storage':
            $typeMultiplier = 2000;
            break;
        case 'hazardous materials':
            $typeMultiplier = 5000;
            break;
        default:
            $typeMultiplier = 100;
    }

    $total_cost = ($storage_space * $storageSpaceRate) + ($storage_duration * $storageDurationRate) + $typeMultiplier;
    return $total_cost;
}
?>

<h2>Edit Inventory Order</h2>
<form action="" method="post">
    <div class="form-group">
        <label for="pickup_address">Pickup Address:</label>
        <input type="text" class="form-control" id="pickup_address" name="pickup_address" value="<?php echo $order['pickup_address']; ?>" required>
    </div>
    <div class="form-group">
        <label for="storage_date">Storage Date:</label>
        <input type="date" class="form-control" id="storage_date" name="storage_date" value="<?php echo $order['storage_date']; ?>" required>
    </div>
    <div class="form-group">
        <label for="storage_space">Storage Space (in feet):</label>
        <input type="number" class="form-control" id="storage_space" name="storage_space" value="<?php echo $order['storage_space']; ?>" required>
    </div>
    <div class="form-group">
        <label for="storage_duration">Storage Duration (in Week):</label>
        <input type="number" class="form-control" id="storage_duration" name="storage_duration" value="<?php echo $order['storage_duration']; ?>" required>
    </div>
    <div class="form-group">
        <label for="location">Location :</label>
        <input type="text" class="form-control" id="location" name="location" value="<?php echo $order['location']; ?>" required>
    </div>
    <div class="form-group">
        <label for="storage_type">Storage Type</label>
        <select class="form-control" id="storage_type" name="storage_type"  value = "<?php echo $order['storage_type']; ?>" required>
            <option value="regular">Regular</option>
            <option value="cold storage">Cold Storage</option>
            <option value="hazardous materials">Hazardous Materials</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update Inventory Order</button>
</form>
<p><a href="manage_inventory_order.php">Back to Manage Inventory Orders</a></p>

<?php include('footer.php'); ?>
