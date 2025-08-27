	<footer>
	    <div class="section-inner-wrap">
	        <a href="index.php" class="logo-link"><img class="logo" src="images/TITI-Logo-White.png" width="150" /></a>
	        <p>Falmouth Harbour<br>St Paul's, Antigua</p>
	        <p>Mon-Sat: 08:00 - 17:00 &nbsp; &bull; &nbsp; Sun: 08:00 - 13:00</p>
	        <p class="tel">+1 (268) 460-1452 &nbsp; &bull; &nbsp; VHF #68 &nbsp; &bull; &nbsp; <a href="mailto:titi@candw.ag">titi@candw.ag</a></p>
	        <nav>
	            <a class="<?php if ($page == 'rentals') echo 'current' ?>" href="index.php"><span>Rentals</span></a> | <a class="<?php if ($page == 'faq') echo 'current' ?>" href="faq.php"><span>Info & FAQ</span></a> | <a href="Vacation Homes"><span>Vacation Homes</span></a> | <a class="<?php if ($page == 'contact') echo 'current' ?>" href="contact.php"><span>Contact</span></a>
	        </nav>
	        <p class="smallprint copyright">&copy; <?php echo date('Y'); ?> Titi Rent-a-Car</p>
	    </div>
	</footer>


	<!-- === JAVASCRIPT === -->

	<script src="js/datetimepicker/jquery.datetimepicker.js" type="text/javascript"></script>
	<script src="js/validity/jquery.validity.min.js" type="text/javascript"></script>
	<?php if ($page == 'rentals') : ?><script src="js/page-rentals.js" type="text/javascript"></script><?php endif; ?>
	<?php if ($page == 'rentalform') : ?><script src="js/page-rentalform.js?v=2" type="text/javascript"></script><?php endif; ?>
	<script>
	    /* ========== VARIABLES / FUNCTIONS ========== */
	    function scrollTo(element, speed) {
	        speed = !speed ? 1000 : speed;
	        $('html, body').delay(100).animate({
	            scrollTop: element.offset().top
	        }, speed);
	    }
	    var today = new Date();
	    var monthName = new Array();
	    monthName[0] = "January";
	    monthName[1] = "February";
	    monthName[2] = "March";
	    monthName[3] = "April";
	    monthName[4] = "May";
	    monthName[5] = "June";
	    monthName[6] = "July";
	    monthName[7] = "August";
	    monthName[8] = "September";
	    monthName[9] = "October";
	    monthName[10] = "November";
	    monthName[11] = "December";

	    /* ========== START JQUERY ========== */
	    $(document).ready(function() {

	        if (typeof pageRentalForm == 'function') pageRentalForm();
	        if (typeof pageRentals == 'function') pageRentals();

	        /* ========== GENERAL FUNCTIONALITY ========== */

	        // Submit forms on Submit Button click
	        $('form').on('click', 'a.submit', function(e) {
	            e.preventDefault();
	            $(this).submit();
	        });

	        // Remove error message on input focus
	        $('form input, form textarea').focus(function() {
	            $('#' + $(this).attr('id') + '-message').fadeOut(240, function() {
	                $(this).remove()
	            });
	        });

	        // Scroll To links
	        $('a.scroll-to').on('click', function(e) {
	            e.preventDefault();
	            scrollTo($($(this).attr('data-scrolltarget')));
	        });

	        // Show mobile menu on icon click for
	        $('#mobile-menu').mousedown(function() {
	            if (!$('header nav').hasClass('showing')) {
	                $('#nav-overlay').fadeIn(240);
	                $('header nav').addClass('showing');
	            } else {
	                $('#nav-overlay').fadeOut(240);
	                $('header nav').removeClass('showing');
	            }
	        });


	        /* ========== FAQ HANDLER ========== */
	        $('.question').on('click', function() {
	            if ($(this).hasClass('showing')) $(this).removeClass('showing');
	            else $(this).addClass('showing');
	        });


	        /* ========== VEHICLE SELECT NAV ========== */
	        // If Option is already selected on load, show those cars
	        if ($('select.vehicle-select').length) {
	            var vehicleType = $('select.vehicle-select').val();
	            $('.vehicle-select-car').hide();
	            if (vehicleType == 'all') $('.vehicle-select-car').show();
	            else $('.vehicle-select-car[data-vehicletype="' + vehicleType + '"]').show();
	        }
	        $('nav.vehicle-select a').on('click', function() {
	            console.log("yes");
	            if ($(this).hasClass('current')) return false;
	            // Determine which car type was selected
	            $('nav.vehicle-select a').removeClass('current');
	            $(this).addClass('current');
	            vehicleType = $(this).attr('id').replace('vehicletype-', '');
	            // Hide / show relevant cars
	            $('.vehicle-select-car').hide();
	            if (vehicleType == 'all') $('.vehicle-select-car').show();
	            else $('.vehicle-select-car[data-vehicletype="' + vehicleType + '"]').show();
	            return false;
	        });
	        $('select.vehicle-select').on('change', function() {
	            // Determine which car type was selected
	            vehicleType = $(this).val();
	            // Hide / show relevant cars
	            $('.vehicle-select-car').hide();
	            if (vehicleType == 'all') $('.vehicle-select-car').show();
	            else $('.vehicle-select-car[data-vehicletype="' + vehicleType + '"]').show();
	            return false;
	        });


	        /* ========== VALIDATION OPTIONS ========== */
	        $.validity.outputs.custom = {
	            start: function() {
	                $('.form-error-message').remove();
	                $('input:text').addClass('success').removeClass('fail');
	            },
	            end: function(results) {
	                if (!results.valid && $(window).scrollTop() > $('.fail:eq(0)').offset().top - 56) scrollTo($('.fail:eq(0)'), 500);
	            },
	            raise: function($obj, msg) {
	                $obj.removeClass('success').addClass('fail');
	                var inputPos = $obj.position();
	                var inputW = $obj.width();
	                var inputH = $obj.height();
	                $('<div class="form-error-message smallprint" id="' + $obj.attr('id') + '-message">' + msg + '</div>').css({
	                    'width': inputW + 'px',
	                    'left': inputPos.left + 'px',
	                    'top': inputPos.top + inputH + 'px'
	                }).hide().insertAfter($obj).fadeIn(240);
	            },
	            raiseAggregate: function($obj, msg) {
	                this.raise($($obj.get($obj.length - 1)), msg);
	            }
	        }
	        $.validity.setup({
	            outputMode: 'custom'
	        });
	    });
	    // CONTACT FORM
	    function sendContact() {
	        var valid;
	        valid = validateContact();
	        if (valid) {
	            jQuery.ajax({
	                url: "includes/contact-send.php",
	                data: 'firstName=' + $("#form-firstname").val() +
	                    '&lastName=' + $("#form-lastname").val() +
	                    '&email=' + $("#form-email").val() +
	                    '&country=' + $("#form-country").val() +
	                    '&message=' + $("#form-message").val(),
	                type: "POST",
	                success: function(data) {
	                    $("#mail-status").html(data);
	                },
	                error: function() {}
	            });
	        }
	    }

	    function validateContact() {
	        var valid = true;
	        $(".demoInputBox").css('background-color', '');
	        $(".info").html('');
	        if (!$("#userName").val()) {
	            $("#userName-info").html("(required)");
	            $("#userName").css('background-color', '#FFFFDF');
	            valid = false;
	        }
	        if (!$("#userEmail").val()) {
	            $("#userEmail-info").html("(required)");
	            $("#userEmail").css('background-color', '#FFFFDF');
	            valid = false;
	        }
	        if (!$("#userEmail").val().match(/^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/)) {
	            $("#userEmail-info").html("(invalid)");
	            $("#userEmail").css('background-color', '#FFFFDF');
	            valid = false;
	        }
	        if (!$("#subject").val()) {
	            $("#subject-info").html("(required)");
	            $("#subject").css('background-color', '#FFFFDF');
	            valid = false;
	        }
	        if (!$("#content").val()) {
	            $("#content-info").html("(required)");
	            $("#content").css('background-color', '#FFFFDF');
	            valid = false;
	        }
	        return valid;
	    }
	</script>
	</body>

	</html>