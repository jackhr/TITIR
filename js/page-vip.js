function pageVIP(){

    /* ========== TAXI / VIP DATETIME PICKERS ========== */
    $('#vip-form-date').datetimepicker({
        scrollMonth:	false,
        timepicker:		false,
        todayButton:	false,
        minDate:		'+01/02/1970',
        format:			'm/d/Y',
        mask:			'2099/19/39',
        yearStart:		today.getFullYear(),
        yearEnd:		today.getFullYear()+1,
    });
    $('#vip-form-time').datetimepicker({
        datepicker:		false,
        format:			'H:i',
        mask:			'29:59',
        defaultTime:	'0',
        step:			15
    });

    /* ========== VIP FORM ========== */
    $('#vip-form').submit(function(e){

        var min = new Date(today);
        var max = new Date();
        max.setFullYear(min.getFullYear()+1);

        // Begin validation
        $.validity.start();

            $('#vip-form-name').require('Enter your name.');
            $('#vip-form-email').require('Enter your email.').match('email','Enter a valid email.');
            $('#vip-form-phone').match('number','Enter your phone number without dashes or spaces.');
            $('#vip-form-date').require('Choose a date for your taxi.').match('date', 'Choose a date for your taxi.').range(min,max,'Earliest online booking is tomorrow. Call us to book for today.');
            $('#vip-form-time').require('Choose a time for your taxi.').match('time24', 'Choose a time for your taxi.');
            $('#vip-form-pickup').require('Enter a location for pick up.');
            $('#vip-form-destination').require('Enter a destination.');
            $('#vip-form-passengers').require('Enter the number of passengers.').match('number','Enter a number.').range(1,99,'Enter a number between 1 and 99.');

        var result = $.validity.end();

        // On successful validation, send data to mail script
        if(result.valid) {
            $('<img src="images/loader.gif" id="form-loader" width="48" height="48" />').appendTo('#vip-form');
            $('.submit.button',this).hide();
            $.ajax({
                type: 'POST',
                url: 'includes/submit-vip.php',
                data: $('#vip-form').serialize(), // serializes the form's elements.
                success: function(data) {
                    // alert(data); // show response from the php script.
                    if(data=='Success') {
                        setTimeout(function(){
                            $('#form-loader').remove();
                            $('<div class="submit-response green"><h3>Thank you for your VIP Escort Request</h3><h4>We\'ll get back to you as soon as possible</h4></div>').appendTo('#vip-form');
                        }, 500);
                    } else {
                        setTimeout(function(){
                            $('#form-loader').remove();
                            $('<div class="submit-response red"><h3>We couldn\'t send your VIP Escort Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('#vip-form');
                        }, 500);
                    }
                },
                error: function(error) {
                    // console.log(error);
                    setTimeout(function(){
                        $('#form-loader').remove();
                        $('<div class="submit-response red"><h3>We couldn\'t send your VIP Escort Request for some reason</h3><h4>Try reloading this page and resubmitting</h4></div>').appendTo('#vip-form');
                    }, 500);
                }
            });
        }

    });
}
