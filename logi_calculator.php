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
        <h1 class="text-center">Logistics Cost Calculator</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="logicostCalculatorForm">
                    <div class="form-group">
                        <label for="distance">Enter Distance (in km) (Price/km = ₹50)</label>
                        <input type="number" class="form-control" id="distance" placeholder="Distance in kilometers" required>
                    </div>
                    <div class="form-group">
                        <label for="weight">Enter Weight (in kg) (Price/kg =₹30)</label>
                        <input type="number" class="form-control" id="weight" placeholder="Weight in kilograms" required>
                    </div>
                    <div class="form-group">
                        <label for="shipmentType">Select Shipment Type</label>
                        <select class="form-control" id="shipmentType" required>
                            <option value="standard">Standard (Price = ₹1,000)</option>
                            <option value="express">Express (Price = ₹2,500)</option>
                            <option value="overnight">Overnight (Price = ₹5,000)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Calculate Cost</button>
                </form>
                <a class="nav-link" href="logistics.php">Back to Logistics </a>
                <a class="nav-link" href="packmate_logistics.php">Home</a>
                <div class="mt-4">
                    <h3>Total Cost: <span id="totalCost">₹0</span></h3>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="logistics_calculator.php"></script>
</body>
</html>
