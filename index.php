<?php $page = 'rentals'; ?>
<?php $pageTitle = 'Titi Rent-a-Car Antigua'; ?>
<?php $description = 'Discover Titi Rent-a-Car in Antigua for top-quality rental cars at competitive prices. Book online easily and enjoy the best vehicle options for your trip.'; ?>
<?php $structuredData = array(
	array(
		'@type' => 'Service',
		'@id' => 'https://www.titirentacarantigua.com/#car-rental-service',
		'name' => 'Car Rental in Antigua',
		'serviceType' => 'Car rental',
		'provider' => array(
			'@id' => 'https://www.titirentacarantigua.com/#organization',
		),
		'areaServed' => array(
			'@type' => 'Place',
			'name' => 'Antigua and Barbuda',
		),
		'url' => 'https://www.titirentacarantigua.com/',
		'description' => $description,
	),
); ?>
<?php include_once 'includes/header.php'; ?>

<section class="masthead background-img">
	<div class="background">
		<video src="/videos/TITI-WebHeader2-251211.mp4" loop autoplay controls="false"></video>
	</div>
	<div class="overlay"></div>
	<div class="section-inner-wrap">
		<hgroup>
			<h1>Titi Rent-a-Car</h1>
			<h3>Book Now:</h3>
		</hgroup>
		<div class="quick-search-box">
			<form>
				<label for="rental-form-pickup">Pick Up On:</label>
				<?php $t = new DateTime('tomorrow'); ?>
				<input
					id="rental-form-pickup"
					type="text"
					name="rental-form-pickup"
					class="date date-range start"
					value="<?php echo $t->format('m/d/Y'); ?>"
					readonly="readonly" />
				<label for="rental-form-dropoff">Return On:</label>
				<input type="text" id="rental-form-dropoff" name="rental-form-dropoff" class="date date-range end" readonly="readonly" />
				<a href="#" class="submit button" id="quick-search-submit">Find Car</a>
			</form>
		</div>
	</div>
</section>

<section class="features background-solid">
	<div class="section-inner-wrap">
		<hgroup>
			<h2>Welcome to Titi Rent-a-Car</h2>
		</hgroup>
		<p class="center clear"><br />Titi Rent A Car provides exceptional car, jeep, and mini-van rentals. Rates are available by the day, for a number of days, a week, or longer. Titi ensures that his guests are personally met on arrival at the airport, whatever the time, and presented with a well-maintained and regularly serviced vehicle ensuring your independence while on the island. As well, town car service for functions and airport pick-up and drop-off are available to ensure your travels are comfortable and pleasant.</p>
		<div class="clear"></div>
		<hgroup style="margin-top: 54px;">
			<h2>VIP Services</h2>
		</hgroup>
		<p class="center clear"><br />Whether it’s a glamorous wedding, a red carpet affair, or a private airport pickup, our elite fleet — featuring Porsche, BMW, Cadillac Escalade, and Toyota Hiace Passenger Bus — redefines what it means to arrive in style. With a professional chauffeur behind every wheel, this isn’t just transportation — it’s a curated experience for life’s most exceptional moments.</p>
		<div class="clear"></div>
	</div>
</section>

<section class="vehicle-select background-solid">
	<div class="section-inner-wrap">
		<hgroup>
			<h2>Our Vehicles</h2>
			<h3>Select a car to continue your booking.</h3>
		</hgroup>
		<nav class="vehicle-select">
			<a class="button current" href="#" id="vehicletype-all">All</a>
			<a class="button" href="#" id="vehicletype-hatchback">Hatchback</a>
			<a class="button" href="#" id="vehicletype-sedan">Sedan</a>
			<a class="button" href="#" id="vehicletype-suv">SUV</a>
			<a class="button" href="#" id="vehicletype-truck">Truck</a>
			<a class="button" href="#" id="vehicletype-van">Van</a>
			<hr>
			<a class="button" href="#" id="vehicletype-vip">VIP</a>
		</nav>
		<select class="vehicle-select button">
			<option value="all" selected="selected">Filter Vehicles</option>
			<option value="hatchback">Hatchbacks</option>
			<option value="sedan">Sedans</option>
			<option value="suv">SUVs</option>
			<option value="truck">Trucks</option>
			<option value="van">Vans</option>
			<option value="vip">VIP</option>
		</select>
		<div class="vehicle-select-all-vehicles">
			<?php
			$rows = array();
			if ($result = mysqli_query($con, "
				SELECT * FROM vehicles 
				WHERE showing = '1' 
				AND type != 'taxi'
				AND category != 'VIP'
				ORDER BY price_day, vehicle;")) {
				$vehicles = $result;
				while ($row = mysqli_fetch_assoc($vehicles)) {
					$rows[] = $row;
				}
			} else {
				echo 'error';
			}

			if ($result = mysqli_query($con, "
				SELECT * FROM vehicles 
				WHERE showing = '1'
				AND category = 'VIP'
				ORDER BY vip_order")) {
				$vehicles = $result;
				while ($row = mysqli_fetch_assoc($vehicles)) {
					$rows[] = $row;
				}
			} else {
				echo 'error';
			}

			?>
			<?php foreach ($rows as $vehicle) : ?>
				<a
					class="vehicle-select-car vehicletype-<?php echo $vehicle['type']; ?>"
					href="rental-form.php?v=<?php echo urlencode($vehicle['slug']); ?>"
					data-vehicletype="<?php echo $vehicle['type'] ?>"
					data-vehiclecategory="<?php echo $vehicle['category'] ?>"
					data-vehicle-slug="<?php echo $vehicle['slug']; ?>">
					<img class="vehicle-image" src="images/vehicles/<?php echo (file_exists("images/vehicles/" . $vehicle['slug'] . ".jpg") ? $vehicle['slug'] : 'unavailable'); ?>.jpg" width="250" height="125" alt="<?php echo htmlspecialchars($vehicle['vehicle'], ENT_QUOTES, 'UTF-8'); ?>" />
					<h4><?php echo $vehicle['vehicle']; ?></h4>

					<?php if (isset($vehicle['category']) && strtoupper($vehicle['category']) === 'VIP') : ?>
						<div class="vehicle-price-day vip">
							<span class="price">VIP</span><br>
						</div>
						<div class="vehicle-price-twoday vip">
							<span class="price">Price on Request</span><br>
						</div>
					<?php else : ?>
						<div class="vehicle-price-day">
							<span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_day']; ?></span><br>
							<span class="days">1 Day</span>
						</div>
						<div class="vehicle-price-twoday">
							<span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_twoday_high']; ?></span><br>
							<span class="days">2+ Days</span>
						</div>
					<?php endif; ?>
					<div class="vehicle-features">
						<div><img src="images/icon/people.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['people']; ?></div>
						<div><img src="images/icon/car.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['4wd'] ? '4WD' : '2WD'; ?></div>
						<div><img src="images/icon/transmission.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['manual'] ? 'Manual' : 'Auto'; ?></div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php include_once 'includes/footer.php'; ?>
