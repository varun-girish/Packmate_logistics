$(document).ready(function () {
    $('#inventoryCalculatorForm').submit(function (event) {
        event.preventDefault();
        
        var storageSpace = parseFloat($('#storageSpace').val());
        var storageDuration = parseFloat($('#storageDuration').val());
        var storageType = $('#storageType').val();
        var totalCost = 0;

        // Base cost per kilogram
        var baseCostPersqft = 100;

        // Cost per kilometer
        var costPerweek = 700;

        // Shipment type multiplier
        var storageMultiplier = {
            'regular': 100,
            'cold storage': 2000,
            'Hazardous materials': 5000
        };

        // Calculate total cost
        if (!isNaN(storageSpace) && !isNaN(storageDuration) && storageType in storageMultiplier) {
            totalCost = (baseCostPersqft * storageSpace + costPerweek * storageDuration) + storageMultiplier[storageType];
        }

        // Display total cost
        $('#totalCost').text('₹' + totalCost.toLocaleString('en-IN'));
    });
});
