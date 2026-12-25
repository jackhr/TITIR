<?php
/** Contact: the contact form (sent as JSON to POST /api/contact, emailed to the office; not stored). */
$page = 'contact';
$path = '/contact';
$title = 'Contact | Titi Rent-a-Car Antigua';
$description = 'Contact Titi Rent-a-Car Antigua easily via our online form, email, phone at +1 (268) 460-1452, or VHF radio #68. We\'re here to assist with your rental needs.';
$structuredData = [[
    '@type' => 'ContactPage',
    '@id' => url('/contact') . '#contactpage',
    'url' => url('/contact'),
    'name' => $title,
    'description' => $description,
    'mainEntity' => ['@id' => url('/') . '#organization'],
]];
$scripts = captcha_script();
include __DIR__ . '/../partials/header.php';
?>

<section class="masthead background-img">
    <div class="background"></div>
    <div class="overlay"></div>
    <div class="section-inner-wrap">
        <hgroup>
            <h1>Contact Titi Rent-a-Car</h1>
        </hgroup>
    </div>
</section>

<section class="features background-solid">
    <div class="section-inner-wrap">
        <hgroup>
            <h2>Contact Us</h2>
            <h3>Fill in the form below and we'll get back to you ASAP.</h3>
        </hgroup>
        <form id="contact-form" data-request-form action="/api/contact" novalidate>
            <input type="text" id="form-firstname" name="firstname" placeholder="First Name" aria-label="First name" maxlength="60" autocomplete="given-name" required><input type="text" id="form-lastname" name="lastname" placeholder="Last Name" aria-label="Last name" maxlength="60" autocomplete="family-name" required><br>
            <div>
                <input type="email" id="form-email" name="email" placeholder="Email" aria-label="Email" maxlength="190" autocomplete="email" required>
                <div id="country-input-container">
                    <input type="text" id="form-country" name="country" placeholder="Country" aria-label="Country" list="countries" maxlength="80" autocomplete="country-name" required>
                    <datalist id="countries">
                    <option value="Afghanistan">
                    <option value="Albania">
                    <option value="Algeria">
                    <option value="Andorra">
                    <option value="Angola">
                    <option value="Antigua and Barbuda">
                    <option value="Argentina">
                    <option value="Armenia">
                    <option value="Australia">
                    <option value="Austria">
                    <option value="Azerbaijan">
                    <option value="Bahamas">
                    <option value="Bahrain">
                    <option value="Bangladesh">
                    <option value="Barbados">
                    <option value="Belarus">
                    <option value="Belgium">
                    <option value="Belize">
                    <option value="Benin">
                    <option value="Bhutan">
                    <option value="Bolivia">
                    <option value="Bosnia and Herzegovina">
                    <option value="Botswana">
                    <option value="Brazil">
                    <option value="Brunei">
                    <option value="Bulgaria">
                    <option value="Burkina Faso">
                    <option value="Burundi">
                    <option value="Cabo Verde">
                    <option value="Cambodia">
                    <option value="Cameroon">
                    <option value="Canada">
                    <option value="Central African Republic">
                    <option value="Chad">
                    <option value="Chile">
                    <option value="China">
                    <option value="Colombia">
                    <option value="Comoros">
                    <option value="Democratic Republic of the Congo">
                    <option value="Republic of the Congo">
                    <option value="Costa Rica">
                    <option value="Cote d'Ivoire">
                    <option value="Croatia">
                    <option value="Cuba">
                    <option value="Cyprus">
                    <option value="Czechia">
                    <option value="Denmark">
                    <option value="Djibouti">
                    <option value="Dominica">
                    <option value="Dominican Republic">
                    <option value="Ecuador">
                    <option value="Egypt">
                    <option value="El Salvador">
                    <option value="Equatorial Guinea">
                    <option value="Eritrea">
                    <option value="Estonia">
                    <option value="Eswatini">
                    <option value="Ethiopia">
                    <option value="Fiji">
                    <option value="Finland">
                    <option value="France">
                    <option value="Gabon">
                    <option value="Gambia">
                    <option value="Georgia">
                    <option value="Germany">
                    <option value="Ghana">
                    <option value="Greece">
                    <option value="Grenada">
                    <option value="Guatemala">
                    <option value="Guinea">
                    <option value="Guinea-Bissau">
                    <option value="Guyana">
                    <option value="Haiti">
                    <option value="Honduras">
                    <option value="Hungary">
                    <option value="Iceland">
                    <option value="India">
                    <option value="Indonesia">
                    <option value="Iran">
                    <option value="Iraq">
                    <option value="Ireland">
                    <option value="Israel">
                    <option value="Italy">
                    <option value="Jamaica">
                    <option value="Japan">
                    <option value="Jordan">
                    <option value="Kazakhstan">
                    <option value="Kenya">
                    <option value="Kiribati">
                    <option value="Kosovo">
                    <option value="Kuwait">
                    <option value="Kyrgyzstan">
                    <option value="Laos">
                    <option value="Latvia">
                    <option value="Lebanon">
                    <option value="Lesotho">
                    <option value="Liberia">
                    <option value="Libya">
                    <option value="Liechtenstein">
                    <option value="Lithuania">
                    <option value="Luxembourg">
                    <option value="Madagascar">
                    <option value="Malawi">
                    <option value="Malaysia">
                    <option value="Maldives">
                    <option value="Mali">
                    <option value="Malta">
                    <option value="Marshall Islands">
                    <option value="Mauritania">
                    <option value="Mauritius">
                    <option value="Mexico">
                    <option value="Micronesia">
                    <option value="Moldova">
                    <option value="Monaco">
                    <option value="Mongolia">
                    <option value="Montenegro">
                    <option value="Morocco">
                    <option value="Mozambique">
                    <option value="Myanmar">
                    <option value="Namibia">
                    <option value="Nauru">
                    <option value="Nepal">
                    <option value="Netherlands">
                    <option value="New Zealand">
                    <option value="Nicaragua">
                    <option value="Niger">
                    <option value="Nigeria">
                    <option value="North Korea">
                    <option value="North Macedonia">
                    <option value="Norway">
                    <option value="Oman">
                    <option value="Pakistan">
                    <option value="Palau">
                    <option value="Palestine">
                    <option value="Panama">
                    <option value="Papua New Guinea">
                    <option value="Paraguay">
                    <option value="Peru">
                    <option value="Philippines">
                    <option value="Poland">
                    <option value="Portugal">
                    <option value="Qatar">
                    <option value="Romania">
                    <option value="Russia">
                    <option value="Rwanda">
                    <option value="Saint Kitts and Nevis">
                    <option value="Saint Lucia">
                    <option value="Saint Vincent and the Grenadines">
                    <option value="Samoa">
                    <option value="San Marino">
                    <option value="Sao Tome and Principe">
                    <option value="Saudi Arabia">
                    <option value="Senegal">
                    <option value="Serbia">
                    <option value="Seychelles">
                    <option value="Sierra Leone">
                    <option value="Singapore">
                    <option value="Slovakia">
                    <option value="Slovenia">
                    <option value="Solomon Islands">
                    <option value="Somalia">
                    <option value="South Africa">
                    <option value="South Korea">
                    <option value="South Sudan">
                    <option value="Spain">
                    <option value="Sri Lanka">
                    <option value="Sudan">
                    <option value="Suriname">
                    <option value="Sweden">
                    <option value="Switzerland">
                    <option value="Syria">
                    <option value="Taiwan">
                    <option value="Tajikistan">
                    <option value="Tanzania">
                    <option value="Thailand">
                    <option value="Timor-Leste">
                    <option value="Togo">
                    <option value="Tonga">
                    <option value="Trinidad and Tobago">
                    <option value="Tunisia">
                    <option value="Turkey">
                    <option value="Turkmenistan">
                    <option value="Tuvalu">
                    <option value="Uganda">
                    <option value="Ukraine">
                    <option value="United Arab Emirates (UAE)">
                    <option value="United Kingdom (UK)">
                    <option value="United States of America (USA)">
                    <option value="Uruguay">
                    <option value="Uzbekistan">
                    <option value="Vanuatu">
                    <option value="Vatican City (Holy See)">
                    <option value="Venezuela">
                    <option value="Vietnam">
                    <option value="Yemen">
                    <option value="Zambia">
                    <option value="Zimbabwe">
                    </datalist>
                </div>
            </div>
            <div class="form-hp" aria-hidden="true"><input type="text" name="<?= e(FORM_HONEYPOT) ?>" value="" tabindex="-1" autocomplete="off"></div>
            <textarea id="form-message" name="message" placeholder="Your message." aria-label="Your message" maxlength="5000" required></textarea><br>
<?php include __DIR__ . '/../partials/captcha.php'; ?>
            <button class="button" type="submit" id="contact-submit"<?= captcha_enabled() ? ' disabled' : '' ?>>Submit</button>
            <div class="form-status" role="status" aria-live="polite"></div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
