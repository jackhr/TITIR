function pageTaxi(){

    /* ========== TAXI / VIP DATETIME PICKERS ========== */
    $('#taxi-form-date').datetimepicker({
        scrollMonth:	false,
        timepicker:		false,
        todayButton:	false,
        minDate:		'+01/02/1970',
        format:			'm/d/Y',
        mask:			'2099/19/39',
        yearStart:		today.getFullYear(),
        yearEnd:		today.getFullYear()+1,
    });
    $('#taxi-form-time').datetimepicker({
        datepicker:		false,
        format:			'H:i',
        mask:			'29:59',
        defaultTime:	'0',
        step:			15
    });

    /* ========== TAXI FORM ========== */
    $('#taxi-form').submit(function(e){

        var min = new Date(today);
        var max = new Date();
        max.setFullYear(min.getFullYear()+1);

        $.validity.start();

            $('#taxi-form-name').require('Enter your name.');
            $('#taxi-form-email').require('Enter your email.').match('email','Enter a valid email.');
            $('#taxi-form-phone').match('number','Enter your phone number without dashes or spaces.');
            $('#taxi-form-date').require('Choose a date for your taxi.').match('date', 'Choose a date for your taxi.').range(min,max,'Earliest online booking is tomorrow. Call us to book for today.');
            $('#taxi-form-time').require('Choose a time for your taxi.').match('time24', 'Choose a time for your taxi.');
            $('#taxi-form-pickup').require('Enter a location for pick up.');
            $('#taxi-form-destination').require('Enter a destination.');
            $('#taxi-form-passengers').require('Enter the number of passengers.').match('number','Enter a number.').range(1,99,'Enter a number between 1 and 99.');

        var result = $.validity.end();

        // On successful validation
        if(result.valid) {
            $('<img src="images/loader.gif" id="form-loader" width="48" height="48" />').appendTo('#taxi-form');
            $('.submit.button',this).hide();
            $.ajax({
                type: 'POST',
                url: 'includes/submit-taxi.php',
                data: $('#taxi-form').serialize(), // serializes the form's elements.
                success: function(data) {
                    // alert(data); // show response from the php script.
                    if(data=='Success') {
                        setTimeout(function(){
                            $('#form-loader').remove();
                            $('<div class="submit-response green"><h3>Thank you for your Taxi Request</h3><h4>We\'ll get back to you as soon as possible</h4></div>').appendTo('#taxi-form');
                        }, 500);
                    } else {
                        setTimeout(function(){
                            $('#form-loader').remove();
                            $('<div class="submit-response red"><h3>We couldn\'t send your Taxi Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('#taxi-form');
                        }, 500);
                    }
                },
                error: function(error) {
                    // console.log(error);
                    setTimeout(function(){
                        $('#form-loader').remove();
                        $('<div class="submit-response red"><h3>We couldn\'t send your Taxi Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('#taxi-form');
                    }, 500);
                }
            });
        }
    });

}
