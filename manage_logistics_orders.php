<?php
include('header.php');
include('db.php');

// Fetch all inventory orders
$sql = "SELECT * FROM logistics_orders";
$result = $conn->query($sql);
?>

<h2>Manage Logistics Orders</h2>
<a href="add_logistics_order.php" class="btn btn-primary mb-3">Add New Logistics Order</a>
<table class="table table-bordered">
    <thead>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="styles.css">
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Name</th>
            <th>Phone</th>           
            <th>Order Date</th>
            <th>Pickup Address</th>
            <th>Delivery Address</th>
            <th>Distance</th>
            <th>Weight</th>
            <th>Shipment Date</th>
            <th>Shipment Type </th>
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
            <td><?php echo $row['weight']; ?></td>
            <td><?php echo $row['shipment_date']; ?></td>
            <td><?php echo $row['shipment_type']; ?></td>
            <td><?php echo $row['total_cost']; ?></td>
            <td>
                <a href="edit_logistics_orders.php?id=<?php echo $row['order_id']; ?>" class="btn btn-warning">Edit</a>
                <a href="delete_logistics_orders.php?id=<?php echo $row['order_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$conn->close();
include('footer.php');
?>
