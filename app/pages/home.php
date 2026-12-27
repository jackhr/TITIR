<?php
/**
 * Home page (Rentals): the header video with the quick date search, the welcome and VIP texts, and the vehicle
 * list (from the database, managed in the admin). Each vehicle links to the rental form with that vehicle chosen;
 * after a date search the links carry the dates too (public/assets/js/site.js).
 * @var list<array> $vehicles
 */
$page = 'rentals';
$path = '/';
$title = 'Titi Rent-a-Car Antigua';
$description = 'Discover Titi Rent-a-Car in Antigua for top-quality rental cars at competitive prices. Book online easily and enjoy the best vehicle options for your trip.';
$structuredData = [[
    '@type' => 'Service',
    '@id' => url('/') . '#car-rental-service',
    'name' => 'Car Rental in Antigua',
    'serviceType' => 'Car rental',
    'provider' => ['@id' => url('/') . '#organization'],
    'areaServed' => ['@type' => 'Place', 'name' => 'Antigua and Barbuda'],
    'url' => url('/'),
    'description' => $description,
]];
include __DIR__ . '/../partials/header.php';
$tomorrow = new DateTimeImmutable('tomorrow');
?>

<section class="masthead background-img">
	<div class="background">
		<video src="<?= e(asset('video/titi-header.mp4')) ?>" poster="<?= e(asset('video/titi-header.jpg')) ?>" autoplay muted loop playsinline preload="auto" aria-hidden="true"></video>
	</div>
	<div class="overlay"></div>
	<div class="section-inner-wrap">
		<hgroup>
			<h1>Titi Rent-a-Car</h1>
			<h3>Book Now:</h3>
		</hgroup>
		<div class="quick-search-box">
			<form id="quick-search" novalidate>
				<label for="quick-search-pickup">Pick Up On:</label>
				<input id="quick-search-pickup" type="date" name="pickup" class="date" value="<?= e($tomorrow->format('Y-m-d')) ?>" min="<?= e($tomorrow->format('Y-m-d')) ?>" required>
				<label for="quick-search-return">Return On:</label>
				<input id="quick-search-return" type="date" name="return" class="date" min="<?= e($tomorrow->modify('+1 day')->format('Y-m-d')) ?>" required>
				<button type="submit" class="submit button" id="quick-search-submit">Find Car</button>
				<p class="form-error-message smallprint" role="alert" hidden></p>
			</form>
		</div>
	</div>
</section>

<section class="features background-solid">
	<div class="section-inner-wrap">
		<hgroup>
			<h2>Welcome to Titi Rent-a-Car</h2>
		</hgroup>
		<p class="center clear"><br>Titi Rent A Car provides exceptional car, jeep, and mini-van rentals. Rates are available by the day, for a number of days, a week, or longer. Titi ensures that his guests are personally met on arrival at the airport, whatever the time, and presented with a well-maintained and regularly serviced vehicle ensuring your independence while on the island. As well, town car service for functions and airport pick-up and drop-off are available to ensure your travels are comfortable and pleasant.</p>
		<div class="clear"></div>
		<hgroup class="vip-heading">
			<h2>VIP Services</h2>
		</hgroup>
		<p class="center clear"><br>Whether it’s a glamorous wedding, a red carpet affair, or a private airport pickup, our elite fleet — featuring Porsche, BMW, Cadillac Escalade, and Toyota Hiace Passenger Bus — redefines what it means to arrive in style. With a professional chauffeur behind every wheel, this isn’t just transportation — it’s a curated experience for life’s most exceptional moments.</p>
		<div class="clear"></div>
	</div>
</section>

<section class="vehicle-select background-solid" id="vehicles">
	<div class="section-inner-wrap">
		<hgroup>
			<h2>Our Vehicles</h2>
			<h3>Select a car to continue your booking.</h3>
		</hgroup>
<?php include __DIR__ . '/../partials/vehicle-filter.php'; ?>
		<div class="vehicle-select-all-vehicles">
<?php foreach ($vehicles as $vehicle) { $vip = vehicle_is_vip($vehicle); ?>
			<a class="vehicle-select-car vehicletype-<?= e($vehicle['type']) ?>" href="/rental-form?v=<?= e(rawurlencode((string) $vehicle['slug'])) ?>" data-vehicletype="<?= e($vehicle['type']) ?>" data-vehiclecategory="<?= e($vehicle['category']) ?>" data-vehicle-slug="<?= e($vehicle['slug']) ?>">
<?php include __DIR__ . '/../partials/vehicle-card.php'; ?>
			</a>
<?php } ?>
		</div>
	</div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
