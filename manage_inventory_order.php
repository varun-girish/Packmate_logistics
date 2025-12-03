<?php
include('header.php');
include('db.php');

// Fetch all inventory orders
$sql = "SELECT * FROM inventory_orders";
$result = $conn->query($sql);
?>

<h2>Manage Inventory Orders</h2>
<a href="add_inventory_order.php" class="btn btn-primary mb-3">Add New Inventory Order</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Name</th>
            <th>Phone</th>           
            <th>Order Date</th>
            <th>Location</th>
            <th>Pickup Address</th>
            <th>Product Description</th>
            <th>Storage Space(feet)</th>
            <th>Storage Duration(week)</th>
            <th>Storage Date</th>
            <th>Storage Type </th>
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
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['pickup_address']; ?></td>
            <td><?php echo $row['product_description']; ?></td>
            <td><?php echo $row['storage_space']; ?></td>
            <td><?php echo $row['storage_duration']; ?></td>
            <td><?php echo $row['storage_date']; ?></td>
            <td><?php echo $row['storage_type']; ?></td>
            <td><?php echo $row['total_cost']; ?></td>
            <td>
                <a href="edit_inventory_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-warning">Edit</a>
                <br>
                <a href="delete_inventory_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$conn->close();
include('footer.php');
?>
