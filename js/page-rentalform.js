function pageRentalForm() {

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
        minDate: '+01/02/1970',
        format: 'm/d/Y',
        mask: true,
        yearStart: today.getFullYear(),
        yearEnd: today.getFullYear() + 2,
        onShow: function (ct) {
            this.setOptions({ minDate: $('#rental-form-pickup').val() ? $('#rental-form-pickup').val() : '+1970/01/02' });
        }
    });

    // Low season: Jun 1 - Jul 14 and Aug 16 - Oct 31 (keep in sync with rental-form.php)
    function isLowSeason(date) {
        var year = date.getFullYear();
        return (new Date(year, 5, 1) <= date && date <= new Date(year, 6, 14))
            || (new Date(year, 7, 16) <= date && date <= new Date(year, 9, 31));
    }

    var vehicleSelected, vehicleCost, pickup, dropoff, duration;
    $('.rental-form-section hgroup').on('click', function () {
        var thisSection = $(this).closest('.rental-form-section');
        if (thisSection.hasClass('complete') && !thisSection.hasClass('current')) {
            $('.rental-form-section.current').removeClass('current');
            thisSection.addClass('current');
        }

    });


    /* ========== VEHICLE SELECT SECTION ========== */
    // If car was selected on homepage, skip section
    if ($('.vehicle-select-car.selected').length) {
        $('#preview-vehicle').html('You\'ve selected a ' + $('.vehicle-select-car.selected').data('vehiclename') + ' ...');
        $('#rental-form-vehicle-selected').val($('.vehicle-select-car.selected').data('vehiclename'));
        // $('input[name="insurance"]').attr('disabled','disabled').removeAttr('checked');
        $('#rental-form-insurancenone').attr('checked', 'checked').removeAttr('disabled').parent().removeClass('disabled');
        $('#insurance-vehicle').text($('.vehicle-select-car.selected').data('vehiclename'));
        $('#insurance-price').text($('.vehicle-select-car.selected').data('insurance'));
        $('#rental-form-insurance').attr('insuranceprice', $('.vehicle-select-car.selected').data('insurance'));
        $('#rental-form-insurance').data('insuranceprice', $('.vehicle-select-car.selected').data('insurance'));
        switch ($('.vehicle-select-car.selected').data('vehiclecategory')) {
            case "C-2": $('#insurance-minimum').text('1500'); break;
            case "C-1": $('#insurance-minimum').text('1500'); break;
            case "B-2": $('#insurance-minimum').text('1800'); break;
            case "B-1": $('#insurance-minimum').text('2300'); break;
            case "A-3": $('#insurance-minimum').text('2800'); break;
            case "A-2": $('#insurance-minimum').text('2800'); break;
            case "AA-1": $('#insurance-minimum').text('3000'); break;
            case "A-1": $('#insurance-minimum').text('3500'); break;
            case "A-A": $('#insurance-minimum').text('4000'); break;
            case "VIP": $('#insurance-minimum').text('0'); break;
            default: $('#insurance-minimum').text('1500'); break;
        }
        // Move to next section
        $('.rental-form-section.current').removeClass('current').addClass('complete');
        $('.rental-form-section[data-section-index=2]').addClass('current');
        scrollTo($('.rental-form-section[data-section-index=2]'));
    }
    $('.vehicle-select-car').on('click', function () {
        console.log("STATE:", STATE);
        STATE.selectedVehicle = STATE.vehicles.find(v => v.slug === $(this).data('vehicleslug'));
        console.log('Selected vehicle:', STATE.selectedVehicle);
        const isVip = $(this).data('is-vip') === 1;
        $('[data-group="non-vip"]').toggle(!isVip);
        $('.rental-overview-content').hide();
        $('.rental-overview-content' + (isVip ? '.vip' : '.non-vip')).show();
        $('.vehicle-select-car').removeClass('selected');
        $('#rental-form-vehicle-selected').val($(this).data('vehiclename'));
        $(this).addClass('selected');

        $('#preview-vehicle').html('You\'ve selected a ' + $(this).data('vehiclename') + ' ...');
        // $('input[name="insurance"]').attr('disabled','disabled').removeAttr('checked');
        $('#rental-form-insurancenone').attr('checked', 'checked').removeAttr('disabled').parent().removeClass('disabled');
        $('#insurance-vehicle').text($('.vehicle-select-car.selected').data('vehiclename'));
        $('#insurance-price').text($('.vehicle-select-car.selected').data('insurance'));
        $('#rental-form-insurance').attr('insuranceprice', $('.vehicle-select-car.selected').data('insurance'));
        $('#rental-form-insurance').data('insuranceprice', $('.vehicle-select-car.selected').data('insurance'));
        switch ($('.vehicle-select-car.selected').data('vehiclecategory')) {
            case "C-2": $('#insurance-minimum').text('1500'); break;
            case "C-1": $('#insurance-minimum').text('1500'); break;
            case "B-2": $('#insurance-minimum').text('1800'); break;
            case "B-1": $('#insurance-minimum').text('2300'); break;
            case "A-3": $('#insurance-minimum').text('2800'); break;
            case "A-2": $('#insurance-minimum').text('2800'); break;
            case "AA-1": $('#insurance-minimum').text('3000'); break;
            case "A-1": $('#insurance-minimum').text('3500'); break;
            case "A-A": $('#insurance-minimum').text('4000'); break;
            case "VIP": $('#insurance-minimum').text('0'); break;
            default: $('#insurance-minimum').text('1500'); break;
        }

        // Move to next section
        $('.rental-form-section.current').removeClass('current').addClass('complete');
        $('.rental-form-section[data-section-index=2]').addClass('current');
        scrollTo($('.rental-form-section[data-section-index=2]'));
    });

    /* ========== DETAILS SECTION ========== */
    $('#rental-form-licenseexpiration').datetimepicker({
        timepicker: false,
        scrollMonth: false,
        todayButton: false,
        mask: true,
        format: 'm/d/Y'
    });

    // Switch / add input on Pick Up Location change
    $('#' + $('#rental-form-pickuploc option:selected').attr('id') + '-details').show();
    $('#rental-form-pickuploc').on('change', function () {
        $('.rental-form-pickuploc-details').hide();
        $('.form-error-message').hide();
        $('#' + $('option:selected', this).attr('id') + '-details').show();
    });
    $('.rental-form-section.details form').submit(function (e) {

        // Begin validation
        $.validity.start();

        var min = new Date(today);
        var max = new Date();
        max.setFullYear(min.getFullYear() + 3);
        $('input#rental-form-pickup').require('Choose a date to pick up your vehicle.').match('date', 'Choose a date to pick up your vehicle.').range(min, max, 'Earliest online pick up is tomorrow. Call us to pick up today.');

        min = new Date($('#rental-form-pickup').val());
        min.setDate(min.getDate() + 1);
        $('input#rental-form-dropoff').require('Choose a date to return your vehicle.').match('date', 'Choose a date to return your vehicle.').range(min, max, 'Your return date must be at least one day after pick up.');
        $('input#rental-form-pickuploc').require('Enter a location for pick up.');
        var selectedPickupLocation = $('#rental-form-pickuploc option:selected').attr('id');
        if (selectedPickupLocation == 'rental-form-pickuploc-airport') $('#rental-form-pickuploc-airport-details').require('Please enter your flight #.');
        else if (selectedPickupLocation == 'rental-form-pickuploc-hotel') $('#rental-form-pickuploc-hotel-details').require('Please enter the hotel name.');
        else if (selectedPickupLocation == 'rental-form-pickuploc-other') $('#rental-form-pickuploc-other-details').require('Please enter your preferred pickup location.');
        $('input#rental-form-name').require('Enter your name.');
        $('input#rental-form-phone').require('Enter your phone number.').match('number', 'Enter your phone number without dashes or spaces.');
        $('input#rental-form-email').require('Enter your email.').match('email', 'Enter a valid email.');
        if (STATE.selectedVehicle.category !== 'VIP') $('input#rental-form-licencenumber').require('Enter your license number.');
        min = new Date($('#rental-form-dropoff').val());
        min.setDate(min.getDate() + 1);
        max.setFullYear(max.getFullYear() + 50);
        $('input#rental-form-licenseexpiration').require('Choose a license exiration date.').match('date', 'Choose a license exiration date.').range(min, max, 'Your license must be valid until car renturn.');

        var result = $.validity.end();

        // On successful validation
        if (result.valid) {
            pickup = new Date($('#rental-form-pickup').val());
            dropoff = new Date($('#rental-form-dropoff').val());
            duration = Math.round((dropoff - pickup) / (1000 * 60 * 60 * 24));
            $('#preview-details').html('... From ' + $('#rental-form-pickup').val() + ' for ' + duration + ' day' + (duration > 1 ? 's ' : ' ') + 'until ' + $('#rental-form-dropoff').val() + ' ...');
            // Change 'Your Name:' text
            $('.rental-form-section.current').removeClass('current').addClass('complete');
            $('.rental-form-section[data-section-index=3]').addClass('current');
            scrollTo($('.rental-form-section[data-section-index=3]'));
            console.log("here");
            $('#preview-addons').html("");
        }

    });

    /* ========== ADD-ONS SECTION ========== */
    $('.rental-form-section.add-ons form').submit(function (e) {
        const selectedVehicle = STATE.selectedVehicle;
        let insuranceText = '... ';
        if (selectedVehicle.category === 'VIP') {
            insuranceText += 'With ';
            const hasChildSeat = $('#rental-form-childseat').is(':checked');
            insuranceText += hasChildSeat ? 'Child Seat' : ' No Child Seat';
            console.log("insuranceText for VIP:", insuranceText);
        } else {
            insuranceText += $('input[name="insurance"]:checked').attr('data-preview-text');
            if ($('#rental-form-childseat:checked').length) {
                insuranceText += ' &amp; ' + $('#rental-form-childseat:checked').attr('data-preview-text');
            }
            console.log("insuranceText for non-VIP:", insuranceText);
        }
        console.log("Final insuranceText:", insuranceText);
        $('#preview-addons').html(insuranceText);
        $('.rental-form-section.current').removeClass('current').addClass('complete');
        $('.rental-form-section[data-section-index=4]').addClass('current');
        scrollTo($('.rental-form-section[data-section-index=4]'));

        // Fill in Quote
        var vehicleSlug = $('.vehicle-select-car.selected').data('vehicleslug');
        var vehicleName = $('.vehicle-select-car.selected').data('vehiclename');
        var insurance = $('input[name="insurance"]:checked').data('insuranceprice');
        var childSeat = $('#rental-form-childseat').is(':checked') ? 1 : 0;
        var gps = $('#rental-form-gps').is(':checked') ? 1 : 0;
        var addOnsPrice = childSeat * 5 + insurance + gps * 5;
        var pickupDate = monthName[pickup.getMonth()] + ' ' + pickup.getDate() + ', ' + pickup.getFullYear();

        // Rentals of 2+ days are charged per day at that day's seasonal rate
        var lowDays = 0;
        var highDays = 0;
        var vehiclePriceText, dayPriceText, vehicleTotal;
        if (duration > 1) {
            var lowPrice = $('.vehicle-select-car.selected').data('vehiclepricetwodaylow');
            var highPrice = $('.vehicle-select-car.selected').data('vehiclepricetwodayhigh');
            for (var i = 0; i < duration; i++) {
                var day = new Date(pickup.getFullYear(), pickup.getMonth(), pickup.getDate() + i);
                if (isLowSeason(day)) lowDays++;
                else highDays++;
            }
            vehicleTotal = lowDays * lowPrice + highDays * highPrice;
            if (lowDays && highDays) {
                vehiclePriceText = '$' + lowPrice + ' per Day (' + lowDays + ' low season) + $' + highPrice + ' per Day (' + highDays + ' high season)';
                dayPriceText = (lowPrice + addOnsPrice) + ' / $' + (highPrice + addOnsPrice);
            } else {
                var seasonPrice = lowDays ? lowPrice : highPrice;
                vehiclePriceText = '$' + seasonPrice + ' per Day';
                dayPriceText = seasonPrice + addOnsPrice;
            }
        } else {
            var dayRate = $('.vehicle-select-car.selected').data('vehiclepriceday');
            vehicleTotal = dayRate * duration;
            vehiclePriceText = '$' + dayRate + ' per Day';
            dayPriceText = dayRate + addOnsPrice;
        }
        var total = vehicleTotal + addOnsPrice * duration;

        $('#rental-form-overview-image').attr('src', 'images/vehicles/' + vehicleSlug + '.jpg');
        $('.rental-form-overview-vehicle').text(vehicleName);
        $('#rental-form-overview-vehicleprice').text(vehiclePriceText);
        if (insurance) $('#rental-form-overview-insurance').text('With Insurance: +$' + insurance + ' per Day');
        else $('#rental-form-overview-insurance').text('With No Insurance');
        if (childSeat) $('.rental-form-overview-childseat').show();
        else $('.rental-form-overview-childseat').hide();
        if (gps) $('#rental-form-overview-gps').show();
        else $('#rental-form-overview-gps').hide();
        $('#rental-form-overview-dayprice').text(dayPriceText);
        $('.rental-form-overview-daycount').text(duration + (duration > 1 ? ' Days' : ' Day') + ' from ' + pickupDate);
        $('#rental-form-overview-total').text(total);
        $('#rental-form-quote-total').val(total);

    });

    /* ========== RENTAL FORM SECTION - SUBMIT ========== */
    $('.rental-form-section.submit form').submit(function (e) {

        $('<img src="images/icon/loader.svg" id="form-loader" width="48" height="48" alt="" />').insertAfter($('.submit.button', this));
        $('.submit.button', this).hide();


        var formData = $(this).serialize() + '&' + $('.rental-form-section.details form').serialize() + '&' + $('.rental-form-section.add-ons form').serialize();
        $.ajax({
            type: 'POST',
            url: 'includes/email-request.php',
            data: formData, // serializes the form's elements.
            success: function (data) {
                // alert(data); // show response from the php script.
                console.log("Response from email-request.php:", data);
                if (data == 'Success') {
                    setTimeout(function () {
                        $('#form-loader').remove();
                        $('<div class="submit-response green"><h3>Thank you for your Rental Request</h3><h4>We\'ll get back to you as soon as possible</h4></div>').appendTo('.rental-form-section.submit form');
                    }, 500);
                } else {
                    setTimeout(function () {
                        $('#form-loader').remove();
                        $('<div class="submit-response red"><h3>We couldn\'t send your Rental Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('.rental-form-section.submit form');
                    }, 500);
                }
            },
            error: function (error) {
                // alert(error);
                setTimeout(function () {
                    $('#form-loader').remove();
                    $('<div class="submit-response red"><h3>We couldn\'t send your Rental Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('.rental-form-section.submit form');
                }, 500);
            }
        });

    });
}
