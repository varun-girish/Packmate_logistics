$(document).ready(function () {
    $('#costCalculatorForm').submit(function (event) {
        event.preventDefault();
        
        var homeType = $('#homeType').val();
        var distance = parseFloat($('#distance').val());
        var extraServices = $('#extraServices').val() || [];
        var totalCost = 0;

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
            'select': 0,
            'unpacking': 1500,
            'storage': 3000,
            'insurance': 2500
        };

        // Calculate total base cost
        if (homeType in baseCost) {
            totalCost = baseCost[homeType];
        }

        // Add distance cost
        if (!isNaN(distance)) {
            totalCost += distance * costPerKm;
        }

        // Add extra services cost
        extraServices.forEach(function (service) {
            if (service in extraServiceCosts) {
                totalCost += extraServiceCosts[service];
            }
        });

        // Display total cost
        $('#totalCost').text('₹' + totalCost.toLocaleString('en-IN'));
    });
});
