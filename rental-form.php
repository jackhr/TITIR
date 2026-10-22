<?php $page = 'rentalform'; ?>
<?php $pageTitle = 'Book Now | Titi Rent-a-Car Antigua'; ?>
<?php $description = 'Book your Antigua rental car with Titi Rent-a-Car by selecting your vehicle, trip dates, and rental details through our online request form.'; ?>
<?php $structuredData = array(
    array(
        '@type' => 'Service',
        '@id' => 'https://www.titirentacarantigua.com/rental-form.php#booking-service',
        'name' => 'Online Car Rental Booking Request',
        'serviceType' => 'Car rental booking',
        'url' => 'https://www.titirentacarantigua.com/rental-form.php',
        'description' => $description,
        'provider' => array(
            '@id' => 'https://www.titirentacarantigua.com/#organization',
        ),
        'areaServed' => array(
            '@type' => 'Place',
            'name' => 'Antigua and Barbuda',
        ),
    ),
); ?>
<?php include_once 'includes/header.php'; ?>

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

<section class="rental-form-section vehicle-select background-solid current" data-section-index="1">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header">
            <h2>1. Select Vehicle <img src="images/icon/dropdown.svg" width="24" alt=""></h2>
            <h3 id="preview-vehicle"></h3>
        </hgroup>
        <div class="rental-form-section-content">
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
            <select class="vehicle-select">
                <option value="all" selected="selected">All Vehicles</option>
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
                <?php
                // Check if pickup date is in low season
                $selectedVehicle = null;
                $is_vip = false;
                if (isset($_GET['v'])) {
                    foreach ($rows as $vehicle) {
                        if ($vehicle['slug'] == $_GET['v']) {
                            $selectedVehicle = $vehicle;
                            if ($vehicle['category'] === 'VIP') {
                                $is_vip = true;
                            }
                            break;
                        }
                    }
                }
                $pickupDate = $_GET['itinS'] ? new DateTime($_GET['itinS']) : new DateTime('tomorrow');
                $dropoffDate = new DateTime($_GET['itinE']);
                $pickupYear = $pickupDate->format('Y');
                $lowSeason1Start = new DateTime($pickupYear . '-06-01');
                $lowSeason1End = new DateTime($pickupYear . '-07-14');
                $lowSeason2Start = new DateTime($pickupYear . '-08-16');
                $lowSeason2End = new DateTime($pickupYear . '-10-31');
                if ($lowSeason1Start <= $pickupDate && $pickupDate <= $lowSeason1End) $lowSeason = TRUE;
                else if ($lowSeason2Start <= $pickupDate && $pickupDate <= $lowSeason2End) $lowSeason = TRUE;
                else $lowSeason = FALSE;
                ?>
                <?php foreach ($rows as $vehicle) : ?>
                    <div class="vehicle-select-car vehicletype-<?php echo $vehicle['type']; ?> <?php echo $vehicle['slug'] == $_GET['v'] ? 'selected' : ''; ?>"
                        data-vehiclename="<?php echo $vehicle['vehicle'] ?>"
                        data-vehicleslug="<?php echo $vehicle['slug'] ?>"
                        data-vehicletype="<?php echo $vehicle['type'] ?>"
                        data-vehiclecategory="<?php echo $vehicle['category'] ?>"
                        data-vehiclepriceday="<?php echo $vehicle['price_day'] ?>"
                        data-vehiclepricetwoday="<?php echo $lowSeason ? $vehicle['price_twoday_low'] : $vehicle['price_twoday_high']; ?>"
                        data-vehiclepriceweek="<?php echo $lowSeason ? $vehicle['price_week_low'] : $vehicle['price_week_high']; ?>"
                        data-vehiclepricetwodaylow="<?php echo $vehicle['price_twoday_low'] ?>"
                        data-vehiclepricetwodayhigh="<?php echo $vehicle['price_twoday_high'] ?>"
                        data-insurance="<?php echo $vehicle['insurance'] ?>"
                        data-is-vip="<?php echo (isset($vehicle['category']) && strtoupper($vehicle['category']) === 'VIP') ? '1' : '0'; ?>">

                        <img class="vehicle-image" src="images/vehicles/<?php echo (file_exists("images/vehicles/" . $vehicle['slug'] . ".jpg") ? $vehicle['slug'] : 'unavailable'); ?>.jpg" width="250" height="125" alt="<?php echo htmlspecialchars($vehicle['vehicle'], ENT_QUOTES, 'UTF-8'); ?>" />
                        <h4><?php echo $vehicle['vehicle']; ?></h4>

                        <?php if ($vehicle['category'] === 'VIP') : ?>
                            <div class="vehicle-price-day vip">
                                <span class="price"><?php echo $vehicle['category'] ?></span>
                            </div>
                            <div class="vehicle-price-twoday vip">
                                <span class="price">Price on Request</span>
                            </div>
                        <?php else : ?>
                            <div class="vehicle-price-day">
                                <span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_day'] ?></span><br><span class="days">1 Day</span>
                            </div>
                            <div class="vehicle-price-twoday">
                                <span class="dollar-sign">$</span><span class="price"><?php echo $vehicle['price_twoday_high'] ?></span><br><span class="days">2+ Days</span>
                            </div>
                        <?php endif; ?>

                        <div class="vehicle-features">
                            <div><img src="images/icon/people.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['people']; ?></div>
                            <div><img src="images/icon/car.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['4wd'] ? '4WD' : '2WD'; ?></div>
                            <div><img src="images/icon/transmission.svg" width="25" height="25" alt="" /><br><?php echo $vehicle['manual'] ? 'Manual' : 'Auto'; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="rental-form-section details background-solid" data-section-index="2">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header">
            <h2>2. Enter Details <img src="images/icon/dropdown.svg" width="24" alt=""></h2>
            <h3 id="preview-details"></h3>
        </hgroup>
        <div class="rental-form-section-content">

            <form>
                <label for="rental-form-pickup">Pick Up &nbsp;-&nbsp; Return:</label>

                <input type="text" id="rental-form-pickup" name="fromdate" class="date date-range start" value="<?php echo $pickupDate->format('m/d/Y'); ?>" readonly="readonly" />
                -
                <input type="text" id="rental-form-dropoff" name="todate" class="date date-range end" value="<?php echo $dropoffDate->format('m/d/Y'); ?>" readonly="readonly" />
                <label for="rental-form-pickuploc">Pick Up Location:</label>
                <select id="rental-form-pickuploc" name="pickuploc">
                    <option id="rental-form-pickuploc-englishharbour">Titi Rent-a-Car Office</option>
                    <option id="rental-form-pickuploc-airport">Airport</option>
                    <option id="rental-form-pickuploc-hotel">Your Hotel</option>
                    <option id="rental-form-pickuploc-other">Other</option>
                </select>
                <br />
                <input type="text" class="rental-form-pickuploc-details" name="pickuplocairportdetails" id="rental-form-pickuploc-airport-details" placeholder="Flight # / Arrival Time" />
                <input type="text" class="rental-form-pickuploc-details" name="pickuplochoteldetails" id="rental-form-pickuploc-hotel-details" placeholder="Hotel Name" />
                <input type="text" class="rental-form-pickuploc-details" name="pickuplocotherdetails" id="rental-form-pickuploc-other-details" placeholder="Another Location" />

                <label for="rental-form-name">Contact Name</label>
                <input type="text" id="rental-form-name" name="name" placeholder="John Green" />

                <label for="rental-form-email">&nbsp;&nbsp;&nbsp;Email &nbsp;-&nbsp; Phone:</label>
                <input type="text" id="rental-form-email" name="email" class="email" placeholder="john@gmail.com" />
                -
                <input type="text" id="rental-form-phone" name="phone" placeholder="+447803924762" />

                <label for="rental-form-licencenumber">Driving License Number &nbsp;-&nbsp; Expiration Date:&nbsp;&nbsp;&nbsp;</label>
                <input type="text" id="rental-form-licencenumber" name="licensenum" placeholder="GREEN708271SM9BN" />
                -
                <input type="text" id="rental-form-licenseexpiration" name="licenseexp" class="date" placeholder="04/18/2018" readonly="readonly" /><br />
                <a href="#" class="button submit">Continue</a>
            </form>

        </div>
    </div>
</section>

<section class="rental-form-section add-ons background-solid" data-section-index="3">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header">
            <h2>3. Choose Add-Ons <img src="images/icon/dropdown.svg" width="24" alt=""></h2>
            <h3 id="preview-addons"></h3>
        </hgroup>
        <div class="rental-form-section-content">

            <form>
                <label data-group="non-vip">Insurance Coverage:</label>
                <label data-group="non-vip" class="radio">
                    <input
                        type="radio"
                        id="rental-form-insurancenone"
                        name="insurance"
                        value="No"
                        data-preview-text="With No Insurance"
                        data-insuranceprice="0"
                        checked />No Insurance</label>
                <br data-group="non-vip" />
                <label data-group="non-vip" class="radio">
                    <input
                        type="radio"
                        id="rental-form-insurance"
                        name="insurance"
                        value="Yes"
                        data-preview-text="With Insurance"
                        data-insuranceprice="10" />With Insurance - $<span id="insurance-price"></span> per Day for <span id="insurance-vehicle"></span></label>
                <p data-group="non-vip" class="smallprint">Available for damage in excess of $<span id="insurance-minimum"></span>.</p>
                <label>Add-Ons:</label>
                <label class="radio"><input type="checkbox" id="rental-form-childseat" data-preview-text="a Child Seat" name="childseat" value="Yes" />Child Seat - $5 per Day</label><br />
                <a href="#" class="button submit">Continue</a>
            </form>

        </div>
    </div>
</section>

<section class="rental-form-section submit background-solid" data-section-index="4">
    <div class="section-inner-wrap">
        <hgroup class="form-section-header">
            <h2>4. Submit Request <img src="images/icon/dropdown.svg" width="24" alt=""></h2>
            <!-- <h3>$<span id="rental-form-overview-total">400</span>.00 Total</h3> -->
            <h3></h3>
        </hgroup>
        <div class="rental-form-section-content">
            <br />
            <img id="rental-form-overview-image" src="images/vehicles/kia_picanto.jpg" width="300" height="" alt="Selected rental vehicle preview" />
            <div class="rental-overview-content vip" <?php echo $is_vip ? "" : 'style="display: none;"'; ?>>
                <h3><span class="rental-form-overview-vehicle">Vehicle Name</span></h3>
                <h4 class="rental-form-overview-childseat">With a Child Seat: +$5 per Day</h4>
                <h4>For <span class="rental-form-overview-daycount">5 Days</span></h4>
                <h5>=</h5>
                <h2>Price on Request</h2>
            </div>
            <div class="rental-overview-content non-vip" <?php echo $is_vip ? 'style="display: none;"' : ""; ?>>
                <h3><span class="rental-form-overview-vehicle">Vehicle Name</span>: <span id="rental-form-overview-vehicleprice">$50 per Day</span></h3>
                <h4 id="rental-form-overview-insurance">With No Insurance</h4>
                <h4 class="rental-form-overview-childseat">With a Child Seat: +$5 per Day</h4>
                <h5>=</h5>
                <h3>$<span id="rental-form-overview-dayprice">60</span> per Day</h3>
                <h4>For <span class="rental-form-overview-daycount">5 Days</span></h4>
                <h5>=</h5>
                <h2>$<span id="rental-form-overview-total">400</span> Total</h2>
            </div>
            <form>
                <a href="#" class="button submit">Submit Rental Request</a>
                <input type="hidden" id="rental-form-vehicle-selected" name="v" value="None" />
                <input type="hidden" id="rental-form-quote-total" name="quote" value="0" />
            </form>
            <br><br>
            <ul class="smallprint">
                <li>The vehicle models pictured may vary from those available.</li>
                <li>This request is not a final booking, we'll email you to complete your reservation.</li>
                <li data-group="non-vip">An Antiguan Driving Permit is required by the law at a cost of US$20 per driver. Persons renting should be at least 22 years old.</li>
                <li data-group="non-vip">An additional US$10 - $20 per hour wil be charged if the vehicle is not returned at the agreed time.</li>
                <li data-group="non-vip">Vehicles can be delivered and collected at the Airport or anylocation on island on a min of 2 days rental at no extra cost.</li>
                <li data-group="non-vip">Punctured tyres can be repaired through us at an additional minimum charge of US$35.</li>
                <li data-group="non-vip">All vehicles are rented with a full tank of gas and if on return it is any less (regardless of the amount) the total cost ot refill with be tripled, plus US$20.00 (charge to go and re-fill).</li>
            </ul>
        </div>
    </div>
</section>

<script>
    const STATE = {};
    // hide the vip group elements with jquery
    $(document).ready(function() {
        console.log("time now in rental-form:", Date.now());
        <?php if ($is_vip) : ?>
            $('[data-group="non-vip"]').hide();
        <?php endif; ?>

        STATE.vehicles = <?php echo json_encode($rows); ?>;
        STATE.selectedVehicle = <?php echo json_encode($selectedVehicle); ?>;

        console.log(STATE);
    });
</script>

<?php include_once 'includes/footer.php'; ?>
