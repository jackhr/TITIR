<?php
/**
 * The rental form (/rental-form), four steps as on the old site: 1. vehicle, 2. details, 3. add-ons, 4. the quote
 * and Submit. public/assets/js/site.js runs the steps and shows the quote as the customer goes (from the data-*
 * attributes below: prices, insurance, excess, seasons, add-ons); POST /api/rental-request checks everything again,
 * prices it on the server and stores and emails it (app/data/rental_requests.php).
 * ?v=<slug> preselects a vehicle; ?pickup= and ?return= (Y-m-d) prefill the dates (the old ?itinS= / ?itinE=,
 * m/d/Y, still work).
 * @var list<array> $vehicles @var ?array $selected @var string $pickup @var string $return @var array $seasons
 * @var list<array> $addOns @var array $categories code => excess
 */
$page = 'rentalform';
$path = '/rental-form';
$title = 'Book Now | Titi Rent-a-Car Antigua';
$description = 'Book your Antigua rental car with Titi Rent-a-Car by selecting your vehicle, trip dates, and rental details through our online request form.';
$structuredData = [[
    '@type' => 'Service',
    '@id' => url('/rental-form') . '#booking-service',
    'name' => 'Online Car Rental Booking Request',
    'serviceType' => 'Car rental booking',
    'url' => url('/rental-form'),
    'description' => $description,
    'provider' => ['@id' => url('/') . '#organization'],
    'areaServed' => ['@type' => 'Place', 'name' => 'Antigua and Barbuda'],
]];
$scripts = captcha_script();
include __DIR__ . '/../partials/header.php';
$tomorrow = new DateTimeImmutable('tomorrow');
$isVip = $selected !== null && vehicle_is_vip($selected);
$dropdown = asset('img/icon/dropdown.svg');
$seasonData = array_map(static fn (array $s): array => [$s['start'], $s['end']], $seasons);
?>
<section class="masthead background-img">
    <div class="background"></div>
    <div class="overlay"></div>
    <div class="section-inner-wrap">
        <hgroup>
            <h1>Rent Your Vehicle</h1>
            <h3>Complete the steps below to send us a rental request.</h3>
        </hgroup>
    </div>
</section>

<div id="rental-form" data-seasons="<?= e(json_encode($seasonData)) ?>"<?= $isVip ? ' class="is-vip"' : '' ?>>

<section class="rental-form-section vehicle-select background-solid<?= $selected === null ? ' current' : ' complete' ?>" data-section-index="1">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header" role="button" tabindex="0">
            <h2>1. Select Vehicle <img src="<?= e($dropdown) ?>" width="24" alt=""></h2>
            <h3 id="preview-vehicle"><?= $selected !== null ? 'You\'ve selected a ' . e($selected['vehicle']) . ' ...' : '' ?></h3>
        </hgroup>
        <div class="rental-form-section-content">
<?php include __DIR__ . '/../partials/vehicle-filter.php'; ?>
            <div class="vehicle-select-all-vehicles">
<?php foreach ($vehicles as $vehicle) { $vip = vehicle_is_vip($vehicle); ?>
                <div class="vehicle-select-car vehicletype-<?= e($vehicle['type']) ?><?= $selected !== null && $selected['id'] === $vehicle['id'] ? ' selected' : '' ?>" role="button" tabindex="0"
                    data-vehicletype="<?= e($vehicle['type']) ?>"
                    data-vehiclecategory="<?= e($vehicle['category']) ?>"
                    data-slug="<?= e($vehicle['slug']) ?>"
                    data-name="<?= e($vehicle['vehicle']) ?>"
                    data-vip="<?= $vip ? '1' : '0' ?>"
                    data-price-day="<?= e(vehicle_price($vehicle['price_day'])) ?>"
                    data-price-low="<?= e(vehicle_price($vehicle['price_twoday_low'])) ?>"
                    data-price-high="<?= e(vehicle_price($vehicle['price_twoday_high'])) ?>"
                    data-insurance="<?= e(vehicle_price($vehicle['insurance'])) ?>"
                    data-excess="<?= e(number_format(vehicle_excess($vehicle, $categories))) ?>"
                    data-image="<?= e(vehicle_image_url($vehicle)) ?>">
<?php include __DIR__ . '/../partials/vehicle-card.php'; ?>
                </div>
<?php } ?>
            </div>
        </div>
    </div>
</section>

<section class="rental-form-section details background-solid<?= $selected !== null ? ' current' : '' ?>" data-section-index="2">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header" role="button" tabindex="0">
            <h2>2. Enter Details <img src="<?= e($dropdown) ?>" width="24" alt=""></h2>
            <h3 id="preview-details"></h3>
        </hgroup>
        <div class="rental-form-section-content">
            <form id="rental-details" novalidate>
                <label for="rental-form-pickup">Pick Up &nbsp;-&nbsp; Return:</label>
                <input type="date" id="rental-form-pickup" name="pickup" class="date" value="<?= e($pickup) ?>" min="<?= e($tomorrow->format('Y-m-d')) ?>" required>
                -
                <input type="date" id="rental-form-dropoff" name="return" class="date" value="<?= e($return) ?>" min="<?= e($tomorrow->modify('+1 day')->format('Y-m-d')) ?>" aria-label="Return date" required>
                <label for="rental-form-pickuploc">Pick Up Location:</label>
                <select id="rental-form-pickuploc" name="pickupLocation">
<?php foreach (PICKUP_LOCATIONS as $location => $detail) { ?>
                    <option value="<?= e($location) ?>"><?= e($location) ?></option>
<?php } ?>
                </select>
                <br>
<?php foreach (PICKUP_LOCATIONS as $location => $detail) { if ($detail === null) { continue; } ?>
                <input type="text" class="rental-form-pickuploc-details" data-location="<?= e($location) ?>" name="pickupDetails" placeholder="<?= e($detail) ?>" aria-label="<?= e($detail) ?>" maxlength="200" hidden disabled>
<?php } ?>
                <label for="rental-form-name">Contact Name</label>
                <input type="text" id="rental-form-name" name="name" placeholder="John Green" maxlength="120" autocomplete="name" required>
                <label for="rental-form-email">&nbsp;&nbsp;&nbsp;Email &nbsp;-&nbsp; Phone:</label>
                <input type="email" id="rental-form-email" name="email" class="email" placeholder="john@gmail.com" maxlength="190" autocomplete="email" required>
                -
                <input type="tel" id="rental-form-phone" name="phone" placeholder="+447803924762" maxlength="30" autocomplete="tel" aria-label="Phone" required>
                <div class="non-vip">
                    <label for="rental-form-licencenumber">Driving License Number &nbsp;-&nbsp; Expiration Date:&nbsp;&nbsp;&nbsp;</label>
                    <input type="text" id="rental-form-licencenumber" name="licenseNumber" placeholder="GREEN708271SM9BN" maxlength="60">
                    -
                    <input type="date" id="rental-form-licenseexpiration" name="licenseExpiry" class="date" aria-label="License expiration date">
                </div>
                <br>
                <p class="form-error-message smallprint" role="alert" hidden></p>
                <button type="submit" class="button submit">Continue</button>
            </form>
        </div>
    </div>
</section>

<section class="rental-form-section add-ons background-solid" data-section-index="3">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header" role="button" tabindex="0">
            <h2>3. Choose Add-Ons <img src="<?= e($dropdown) ?>" width="24" alt=""></h2>
            <h3 id="preview-addons"></h3>
        </hgroup>
        <div class="rental-form-section-content">
            <form id="rental-addons" novalidate>
                <div class="non-vip">
                    <label>Insurance Coverage:</label>
                    <label class="radio"><input type="radio" name="insurance" value="0" checked>No Insurance</label><br>
                    <label class="radio"><input type="radio" name="insurance" value="1">With Insurance - $<span class="insurance-price"></span> per Day for <span class="insurance-vehicle"></span></label>
                    <p class="smallprint">Available for damage in excess of $<span class="insurance-minimum"></span>.</p>
                </div>
<?php if ($addOns !== []) { ?>
                <label>Add-Ons:</label>
<?php foreach ($addOns as $addOn) { ?>
                <label class="radio"><input type="checkbox" name="addOns" value="<?= e($addOn['id']) ?>" data-name="<?= e($addOn['name']) ?>" data-price="<?= e(vehicle_price($addOn['price_per_day'])) ?>"><?= e($addOn['name']) ?> - $<?= e(vehicle_price($addOn['price_per_day'])) ?> per Day</label><br>
<?php } ?>
<?php } ?>
                <button type="submit" class="button submit">Continue</button>
            </form>
        </div>
    </div>
</section>

<section class="rental-form-section submit background-solid" data-section-index="4">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header" role="button" tabindex="0">
            <h2>4. Submit Request <img src="<?= e($dropdown) ?>" width="24" alt=""></h2>
            <h3></h3>
        </hgroup>
        <div class="rental-form-section-content">
            <br>
            <img id="rental-form-overview-image" src="<?= e($selected !== null ? vehicle_image_url($selected) : asset('img/titi-logo.png')) ?>" width="300" height="150" alt="Selected rental vehicle preview">
            <div class="rental-overview-content vip-only">
                <h3><span class="rental-form-overview-vehicle"></span></h3>
                <div class="rental-form-overview-addons"></div>
                <h4>For <span class="rental-form-overview-daycount"></span></h4>
                <h5>=</h5>
                <h2>Price on Request</h2>
            </div>
            <div class="rental-overview-content non-vip">
                <h3><span class="rental-form-overview-vehicle"></span>: <span id="rental-form-overview-vehicleprice"></span></h3>
                <h4 id="rental-form-overview-insurance">With No Insurance</h4>
                <div class="rental-form-overview-addons"></div>
                <h5>=</h5>
                <h3>$<span id="rental-form-overview-dayprice"></span> per Day</h3>
                <h4>For <span class="rental-form-overview-daycount"></span></h4>
                <h5>=</h5>
                <h2>$<span id="rental-form-overview-total"></span> Total</h2>
            </div>
            <form id="rental-submit" data-request-form action="/api/rental-request" novalidate>
                <div class="form-hp" aria-hidden="true"><input type="text" name="<?= e(FORM_HONEYPOT) ?>" value="" tabindex="-1" autocomplete="off"></div>
<?php include __DIR__ . '/../partials/captcha.php'; ?>
                <button type="submit" class="button submit"<?= captcha_enabled() ? ' disabled' : '' ?>>Submit Rental Request</button>
                <div class="form-status" role="status" aria-live="polite"></div>
            </form>
            <br><br>
            <ul class="smallprint">
                <li>The vehicle models pictured may vary from those available.</li>
                <li>This request is not a final booking, we'll email you to complete your reservation.</li>
                <li class="non-vip">An Antiguan Driving Permit is required by the law at a cost of US$20 per driver. Persons renting should be at least 22 years old.</li>
                <li class="non-vip">An additional US$10 - $20 per hour will be charged if the vehicle is not returned at the agreed time.</li>
                <li class="non-vip">Vehicles can be delivered and collected at the Airport or any location on island on a min of 2 days rental at no extra cost.</li>
                <li class="non-vip">Punctured tyres can be repaired through us at an additional minimum charge of US$35.</li>
                <li class="non-vip">All vehicles are rented with a full tank of gas and if on return it is any less (regardless of the amount) the total cost to refill will be tripled, plus US$20.00 (charge to go and re-fill).</li>
            </ul>
        </div>
    </div>
</section>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
