<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PackMate Logistics Calculator</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Inventory Cost Calculator</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="inventoryCalculatorForm">
                    <div class="form-group">
                        <div class="form-group">
                            <label for="storageSpace">Storage Space (in Sqft) (price/sqft = ₹100)</label>
                            <input type="number" class="form-control" id="storageSpace" placeholder="Enter storage space" required>
                          </div>
                          <div class="form-group">
                            <label for="storageDuration">Storage Duration (in weeks) (Price/week = ₹700)</label>
                            <input type="number" class="form-control" id="storageDuration" placeholder="Enter storage duration" required>
                          </div>
                          <div class="form-group">
                            <label for="storageType">Storage Type</label>
                            <select class="form-control" id="storageType" required>
                              <option value ="regular">Regular (Price = ₹100)</option>
                              <option value ="cold storage">Cold Storage (Price = ₹2,000)</option>
                              <option value ="Hazardous materials">Hazardous Materials (Price = ₹5,000)</option>
                            </select>
                          </div>
                          <button type="submit" class="btn btn-primary btn-block">Calculate Cost</button>
                </form>
                <a class="nav-link" href="inventory.php">Back to Inventory </a>
                <a class="nav-link" href="packmate_logistics.php">Home</a>
                <div class="mt-4">
                    <h3>Total Cost: <span id="totalCost">₹0</span></h3>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="inventory_calculators.php"></script>
</body>
</html>
