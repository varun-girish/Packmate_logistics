$(document).ready(function () {
    $('#logicostCalculatorForm').submit(function (event) {
        event.preventDefault();
        
        var distance = parseFloat($('#distance').val());
        var weight = parseFloat($('#weight').val());
        var shipmentType = $('#shipmentType').val();
        var totalCost = 0;

        // Base cost per kilogram
        var baseCostPerKg = 30;

        // Cost per kilometer
        var costPerKm = 50;

        // Shipment type multiplier
        var shipmentMultiplier = {
            'standard': 1000,
            'express': 2500,
            'overnight': 5000
        };

        // Calculate total cost
        if (!isNaN(distance) && !isNaN(weight) && shipmentType in shipmentMultiplier) {
            totalCost = (baseCostPerKg * weight + costPerKm * distance) + shipmentMultiplier[shipmentType];
        }

        // Display total cost
        $('#totalCost').text('₹' + totalCost.toLocaleString('en-IN'));
    });
});
