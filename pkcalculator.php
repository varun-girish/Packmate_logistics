<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packers and Movers Cost Calculator - PackMate Logistics</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Packers and Movers Cost Calculator</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="costCalculatorForm">
                    <div class="form-group">
                        <label for="homeType">Select Service Type</label>
                        <select class="form-control" id="homeType" required>
                            <option value="">Choose...</option>
                            <option value="1bhk">1 BHK (Price = ₹5,000) </option>
                            <option value="2bhk">2 BHK (Price = ₹10,000)</option>
                            <option value="3bhk">3 BHK (Price = ₹15,000)</option>
                            <option value="4bhk">4 BHK (Price = ₹20,000)</option>
                            <option value="office">Office Shifting (Price = ₹15,000)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="distance">Enter Distance (in km) (Price/km = ₹15)</label>
                        <input type="number" class="form-control" id="distance" placeholder="Distance in kilometers" required>
                    </div>
                    <div class="form-group">
                        <label for="extraServices">Select Extra Services</label>
                        <select class="form-control" id="extraServices" required>
                            <option value="unpacking">Unpacking (Price = ₹1,500)</option>
                            <option value="storage">Storage (Price = ₹3,000)</option>
                            <option value="insurance">Insurance (Price = ₹2,500)</option>
                            <option value="none">None</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Calculate Cost</button>
                </form>
                <a class="nav-link" href="packers_movers.php">Back to Packers and Movers </a>
                <a class="nav-link" href="packmate_logistics.php">Home</a>
                <div class="mt-4">
                    <h3>Total Cost: <span id="totalCost">₹0</span></h3>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#costCalculatorForm').submit(function (event) {
                event.preventDefault();

                var homeType = $('#homeType').val();
                var distance = parseFloat($('#distance').val());
                var extraService = $('#extraServices').val();
                var totalCost = 0;

                console.log("Home Type: " + homeType);
                console.log("Distance: " + distance);
                console.log("Extra Service: " + extraService);

                // Base cost for different home types
                var baseCost = {
                    '1bhk': 5000,
                    '2bhk': 10000,
                    '3bhk': 15000,
                    '4bhk': 20000,
                    'office': 15000
                };

                // Cost per kilometer
                var costPerKm = 15;

                // Extra service costs
                var extraServiceCosts = {
                    'unpacking': 1500,
                    'storage': 3000,
                    'insurance': 2500,
                    'none': 0
                };

                // Calculate total base cost
                if (homeType in baseCost) {
                    totalCost = baseCost[homeType];
                }

                console.log("Base Cost: " + totalCost);

                // Add distance cost
                if (!isNaN(distance)) {
                    totalCost += distance * costPerKm;
                }

                console.log("Cost after distance: " + totalCost);

                // Add extra service cost
                if (extraService in extraServiceCosts) {
                    totalCost += extraServiceCosts[extraService];
                }

                console.log("Total Cost after extra service: " + totalCost);

                // Display total cost
                $('#totalCost').text('₹' + totalCost.toLocaleString('en-IN'));
            });
        });
    </script>
</body>
</html>
