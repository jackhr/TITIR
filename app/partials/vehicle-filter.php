<?php
/* The filter above a vehicle list (home page and step 1 of the rental form): buttons on wide screens, a select
   on small ones. public/assets/js/site.js shows only the chosen type ("vip" shows the VIP category). */
?>
		<nav class="vehicle-select" aria-label="Vehicle type">
			<a class="button current" href="#" data-filter="all" aria-pressed="true">All</a>
<?php foreach (VEHICLE_FILTERS as $type => [$label]) { ?>
			<a class="button" href="#" data-filter="<?= e($type) ?>" aria-pressed="false"><?= e($label) ?></a>
<?php } ?>
			<hr>
			<a class="button" href="#" data-filter="vip" aria-pressed="false">VIP</a>
		</nav>
		<select class="vehicle-select button" aria-label="Vehicle type">
			<option value="all" selected>Filter Vehicles</option>
<?php foreach (VEHICLE_FILTERS as $type => [, $option]) { ?>
			<option value="<?= e($type) ?>"><?= e($option) ?></option>
<?php } ?>
			<option value="vip">VIP</option>
		</select>
