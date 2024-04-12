<?php
$countries = ["Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Democratic Republic of the Congo", "Republic of the Congo", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czechia", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kosovo", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates (UAE)", "United Kingdom (UK)", "United States of America (USA)", "Uruguay", "Uzbekistan", "Vanuatu", "Vatican City (Holy See)", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"];
?>

<style>
    <?php require("{$_SERVER['DOCUMENT_ROOT']}/contact.css"); ?>
</style>


<form id="contact-form">
    <input type="text" id="form-firstname" name="firstname" placeholder="First Name" required><input type="text" id="form-lastname" name="lastname" placeholder="Last Name" required><br />
    <div>
        <input type="email" id="form-email" name="email" placeholder="Email" required>
        <div id="country-input-container">
            <input type="text" id="form-country" name="country" placeholder="Country" required>
            <div id="countries-container" class="hidden">
                <?php
                foreach ($countries as $country) echo "<div class=\"country-option\">{$country}</div>";
                ?>
                <div class="country-option no-match hidden">No Country By That Name</div>
            </div>
        </div>
    </div>
    <input hidden id="form-pagetitle" name="pagetitle" value="<?php echo $page_h1 ?>">
    <div style="position: absolute; left: -5000px;" aria-hidden="true">
        /* If you are a real person do not fill this in. */
        <input type="text" name="h826r2whj4fi_cjz8jxs2zuwahhhk6" tabindex="-1" value="">
    </div>
    <textarea id="form-message" name="message" placeholder="Your message." required></textarea><br />
    <input class="button" type="submit" id="contact-submit" value="Submit">
    <p id="form-status-sending">Sending...</p>
    <p id="form-status-error">We couldn't send your message for some reason.<br>Please try again later or use a different contact method.</p>
    <p id="form-status-success">Thank you for your message.<br>Someone from Titi Rent-a-Car will contact you ASAP.</p>
</form>

<script>
    $("#form-country").on('focus', function() {
        $("#countries-container").removeClass('hidden');
    }).on('blur', () => {
        setTimeout(() => {
            // Make this async so that options remain clickable before disappearing
            $("#countries-container").addClass('hidden');
        }, 100);
    }).on('input', function() {
        const inputVal = $(this).val().toLowerCase();
        let countryCount = 0;
        $('.country-option:not(.no-match)').each((idx, c) => {
            const country = $(c).text().toLowerCase();
            const listContainsInput = country.includes(inputVal)
            $(c).toggleClass('hidden', !listContainsInput);
            if (listContainsInput) countryCount++;
        })
        $('.country-option.no-match').toggleClass('hidden', !!countryCount);
    });

    $('.country-option:not(.no-match)').on('click', function(e) {
        e.stopPropagation();
        console.log($(this).text());
        $('#form-country').val($(this).text());
        $('#form-country').blur();
    });

    var contactForm = document.getElementById("contact-form");
    var submitButton = document.getElementById("contact-submit");
    contactForm.addEventListener('submit', event => {
        event.preventDefault();
        $(submitButton).hide();
        $("#form-status-success, #form-status-error").hide();
        $("#form-status-sending").fadeIn(300);
        var formData = new FormData(contactForm);
        var sendData = new URLSearchParams(formData);
        fetch("includes/contact-send.php", {
                method: 'POST',
                body: sendData
            }).then(res => res.text())
            .then(function(data) {
                $("#form-status-sending").hide();
                if (data == "SUCCESS") {
                    $("#form-status-success").fadeIn(300);
                    contactForm.reset();
                } else {
                    $("#form-status-error").fadeIn(300);
                    $(submitButton).show();
                }
            });

    });
</script>