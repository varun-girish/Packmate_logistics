<?php
include('header.php');
include('db.php');

// Fetch all shipments
$sql_shipments = "SELECT * FROM shipments";
$result_shipments = $conn->query($sql_shipments);

// Fetch all vehicles
$sql_vehicles = "SELECT * FROM vehicles";
$result_vehicles = $conn->query($sql_vehicles);
?>

<h2>Manage Shipments</h2>

<h3>Shipments</h3>
<a href="add_shipment.php" class="btn btn-primary mb-3">Add New Shipment</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Shipment ID</th>
            <th>Order ID</th>
            <th>Order Type</th>
            <th>Service Type</th>
            <th>Vehicle Details</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result_shipments->fetch_assoc()) : ?>
        <tr>
            <td><?php echo $row['shipment_id']; ?></td>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo ucfirst($row['order_type']); ?></td>
            <td><?php echo ucfirst($row['service_type']); ?></td>
            <td><?php echo $row['vehicle_details']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a href="edit_shipment.php?id=<?php echo $row['shipment_id']; ?>" class="btn btn-warning">Edit</a>
                <a href="delete_shipment.php?id=<?php echo $row['shipment_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this shipment?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Vehicles</h3>
<a href="add_vehicle.php" class="btn btn-primary mb-3">Add New Vehicle</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Reg No</th>
            <th>Vehicle Type</th>
            <th>Model</th>
            <th>Capacity</th>
            <th>Driver Name</th>
            <th>Driver Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result_vehicles->fetch_assoc()) : ?>
        <tr>
            <td><?php echo $row['regno']; ?></td>
            <td><?php echo $row['vehicle_type']; ?></td>
            <td><?php echo $row['model']; ?></td>
            <td><?php echo $row['capacity']; ?></td>
            <td><?php echo $row['driver_name']; ?></td>
            <td><?php echo $row['driver_phone']; ?></td>
            <td>
                <a href="edit_vehicle.php?regno=<?php echo $row['regno']; ?>" class="btn btn-warning">Edit</a>
                <a href="delete_vehicle.php?regno=<?php echo $row['regno']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this vehicle?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$conn->close();
include('footer.php');
?>
