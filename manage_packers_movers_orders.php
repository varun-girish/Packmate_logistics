<?php
include('header.php');
include('db.php');

// Fetch all inventory orders
$sql = "SELECT * FROM packers_movers_orders";
$result = $conn->query($sql);
?>

<h2>Manage Packers And Movers Orders</h2>
<a href="add_packers_movers_orders.php" class="btn btn-primary mb-3">Add New Packers and Movers Order</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Name</th>
            <th>Phone</th>           
            <th>Order Date</th>
            <th>Pickup Address</th>
            <th>Delivery Address</th>
            <th>Distance</th>
            <th>Moving Date</th>
            <th>Service Type</th>
            <th>Extra Services</th>
            <th>Total Cost</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td><?php echo $row['pickup_address']; ?></td>
            <td><?php echo $row['delivery_address']; ?></td>
            <td><?php echo $row['distance']; ?></td>
            <td><?php echo $row['move_date']; ?></td>
            <td><?php echo $row['service_type']; ?></td>
            <td><?php echo $row['extra_services']; ?></td>
            <td><?php echo $row['total_cost']; ?></td>
            <td>
                <a href="edit_packers_movers_orders.php?id=<?php echo $row['order_id']; ?>" class="btn btn-warning">Edit</a>
                <a href="delete_packers_movers_orders.php?id=<?php echo $row['order_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$conn->close();
include('footer.php');
?>
