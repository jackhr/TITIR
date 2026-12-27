<?php
/* One vehicle's card content (photo, name, prices, features), inside the card element of the home page or the
   rental form. @var array $vehicle @var bool $vip */
?>
				<img class="vehicle-image" src="<?= e(vehicle_image_url($vehicle)) ?>" width="250" height="125" alt="<?= e($vehicle['vehicle']) ?>" loading="lazy">
				<h4><?= e($vehicle['vehicle']) ?></h4>
<?php if ($vip) { ?>
				<div class="vehicle-price-day vip"><span class="price">VIP</span></div>
				<div class="vehicle-price-twoday vip"><span class="price">Price on Request</span></div>
<?php } else { ?>
				<div class="vehicle-price-day"><span class="dollar-sign">$</span><span class="price"><?= e(vehicle_price($vehicle['price_day'])) ?></span><br><span class="days">1 Day</span></div>
				<div class="vehicle-price-twoday"><span class="dollar-sign">$</span><span class="price"><?= e(vehicle_price($vehicle['price_twoday_high'])) ?></span><br><span class="days">2+ Days</span></div>
<?php } ?>
				<div class="vehicle-features">
					<div><img src="<?= e(asset('img/icon/people.svg')) ?>" width="25" height="25" alt=""><br><?= e($vehicle['people']) ?></div>
					<div><img src="<?= e(asset('img/icon/car.svg')) ?>" width="25" height="25" alt=""><br><?= $vehicle['4wd'] ? '4WD' : '2WD' ?></div>
					<div><img src="<?= e(asset('img/icon/transmission.svg')) ?>" width="25" height="25" alt=""><br><?= $vehicle['manual'] ? 'Manual' : 'Auto' ?></div>
				</div>
