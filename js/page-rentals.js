function pageRentals() {

    function buildRentalFormURL(vehicleSlug) {
        var rentalFormURL = 'rental-form.php?v=' + encodeURIComponent(vehicleSlug);

        if (itinerarySet) {
            rentalFormURL += '&itinS=' + encodeURIComponent($('#rental-form-pickup').val());
            rentalFormURL += '&itinE=' + encodeURIComponent($('#rental-form-dropoff').val());
        }

        return rentalFormURL;
    }

    function updateVehicleLinks() {
        $('.vehicle-select-car').each(function () {
            var vehicleSlug = $(this).attr('data-vehicle-slug');
            $(this).attr('href', buildRentalFormURL(vehicleSlug));
        });
    }

    $('#rental-form-pickup').datetimepicker({
        timepicker: false,
        scrollMonth: false,
        todayButton: false,
        minDate: '+01/02/1970',
        format: 'm/d/Y',
        yearStart: today.getFullYear(),
        yearEnd: today.getFullYear() + 2
    });
    $('#rental-form-dropoff').datetimepicker({
        timepicker: false,
        scrollMonth: false,
        todayButton: false,
        minDate: $('#rental-form-pickup').val() + 1,
        format: 'm/d/Y',
        mask: true,
        yearStart: today.getFullYear(),
        yearEnd: today.getFullYear() + 2,
        onShow: function (ct) {
            this.setOptions({ minDate: $('#rental-form-pickup').val() ? $('#rental-form-pickup').val() : '+1970/01/02' });
        }
    });

    var itinerarySet = false;
    $('.quick-search-box form').submit(function (e) {

        // Begin validation
        $.validity.start();

        var min = new Date(today);
        var max = new Date();
        max.setFullYear(min.getFullYear() + 3);

        $('#rental-form-pickup').require('Choose a date to pick up your vehicle.').match('date', 'Choose a date to pick up your vehicle.').range(min, max, 'Earliest online pick up is tomorrow. Call us to pick up today.');

        min = new Date($('#rental-form-pickup').val());
        min.setDate(min.getDate() + 1);
        $('#rental-form-dropoff').require('Choose a date to return your vehicle.').match('date', 'Choose a date to return your vehicle.').range(min, max, 'Your return date must be at least one day after pick up.');

        var result = $.validity.end();

        // On successful validation, scroll to vehicle list
        if (result.valid) {
            itinerarySet = true;
            var pickup = new Date($('#rental-form-pickup').val());
            var dropoff = new Date($('#rental-form-dropoff').val());
            var rentalLength = Math.round((dropoff - pickup) / 86400000);
            $('.vehicle-select-car .vehicle-price .price').each(function () { $(this).html($(this).text() * rentalLength); });
            $('.vehicle-select-car .vehicle-price .days').each(function () { $(this).html(rentalLength + ' Day' + (rentalLength > 1 ? 's' : '')); });
            updateVehicleLinks();
            scrollTo($('section.vehicle-select'), 1500);
        } else {
            itinerarySet = false;
            updateVehicleLinks();
        }

    });

    updateVehicleLinks();

}
