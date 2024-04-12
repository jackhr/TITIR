<?php $page = 'rentals'; ?>
<?php $title = 'Titi Rent-a-Car Antigua'; ?>
<?php $description = 'Welcome to Titi Rent-a-Car, with the best selection of rental cars in Antigua.  Competitive prices and vehicles for every need, book online today.'; ?>
<?php include_once 'includes/header.php'; ?>

<section class="masthead background-img">
    <div class="background"></div>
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
                <input type="text" id="rental-form-pickup" name="rental-form-pickup" class="date date-range start" value="<?php echo $t->format('m/d/Y'); ?>" readonly="readonly" />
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
        </nav>
        <select class="vehicle-select button">
            <option value="all" selected="selected">Filter Vehicles</option>
            <option value="hatchback">Hatchbacks</option>
            <option value="sedan">Sedans</option>
            <option value="suv">SUVs</option>
            <option value="truck">Trucks</option>
            <option value="van">Vans</option>
        </select>
        <div class="vehicle-select-all-vehicles">
            <?php
            if ($result = mysqli_query($con, "SELECT * FROM vehicles WHERE showing='1' && type!='vip' && type!='taxi' ORDER BY price_day, vehicle")) {
                $vehicles = $result;
                $rows = array();
                while ($row = mysqli_fetch_assoc($vehicles)) {
                    $rows[] = $row;
                }
            } else {
                echo 'error';
            }

            ?>
            <?php foreach ($rows as $vehicle) { ?>
                <div class="vehicle-select-car vehicletype-<?php echo $vehicle['type']; ?>" data-vehicletype="<?php echo $vehicle['type'] ?>" data-vehicle-slug="<?php echo $vehicle['slug']; ?>">
                    <img class="vehicle-image" src="images/vehicles/<?php echo (file_exists("images/vehicles/" . $vehicle['slug'] . ".jpg") ? $vehicle['slug'] : 'unavailable'); ?>.jpg" width="250" height="125" />
                    <h4><?php echo $vehicle['vehicle']; ?></h4>

                    <div class="vehicle-price-day">
                        <span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_day'] ?></span><br><span class="days">1 Day</span>
                    </div>
                    <div class="vehicle-price-twoday">
                        <span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_twoday_high'] ?></span><br><span class="days">2+ Days</span>
                    </div>
                    <div class="vehicle-features">
                        <div><img src="images/icon/people.svg" width="25" height="25" /><br><?php echo $vehicle['people']; ?></div>
                        <div><img src="images/icon/car.svg" width="25" height="25" /><br><?php echo $vehicle['4wd'] ? '4WD' : '2WD'; ?></div>
                        <div><img src="images/icon/transmission.svg" width="25" height="25" /><br><?php echo $vehicle['manual'] ? 'Manual' : 'Auto'; ?></div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>