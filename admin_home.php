<?php include('header.php'); ?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p class="lead">Manage all aspects of PackMate Logistics from here.</p>
<div id="content">
    <p>Select an option from the menu to manage the respective data.</p>
</div>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="styles.css">

<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="manage_inventory_order.php" class="list-group-item list-group-item-action">Manage Inventory Orders</a>
            <a href="manage_logistics_orders.php" class="list-group-item list-group-item-action">Manage Logistics Orders</a>
            <a href="manage_packers_movers_orders.php" class="list-group-item list-group-item-action">Manage Packers & Movers Orders</a>
            <a href="manage_shipments.php" class="list-group-item list-group-item-action">Manage Shipments</a>
        </div>
    </div>
    <div class="col-md-9">
        <!-- Content will be loaded here based on the selection -->
    </div>
</div>

<?php include('footer.php'); ?>
