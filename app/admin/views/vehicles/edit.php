<?php
/** @var array<string,mixed> $vehicle @var list<string> $types @var array<string,int> $categories class code => excess */
$isNew = $vehicle['id'] === null;
$action = $isNew ? '/admin/vehicles' : '/admin/vehicles/' . $vehicle['id'];
$check = static fn (string $f): string => (int) $vehicle[$f] === 1 ? ' checked' : '';
$money = static fn (mixed $p): string => $p === '' || $p === null ? '' : vehicle_price($p);
?>
<p><a href="/admin/vehicles">← Vehicles</a></p>
<section class="card">
    <h1><?= $isNew ? 'New vehicle' : e($vehicle['vehicle']) ?></h1>
<?php if (!$isNew) { ?>
    <p class="muted">On the site: <a href="<?= e(url('/rental-form?v=' . rawurlencode((string) $vehicle['slug']))) ?>" target="_blank">its rental form ↗</a></p>
<?php } ?>
    <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="vehicle-form">
            <div>
                <div class="grid">
                    <label>Name <input type="text" name="vehicle" value="<?= e($vehicle['vehicle']) ?>" maxlength="30" required></label>
                    <label>Type (the filter on the home page)
                        <select name="type" required>
<?php foreach ($types as $type) { ?>
                            <option value="<?= e($type) ?>"<?= $vehicle['type'] === $type ? ' selected' : '' ?>><?= e(ucfirst($type)) ?></option>
<?php } ?>
                        </select>
                    </label>
                    <label>Insurance class
                        <select name="category" required>
<?php foreach ($categories as $code => $excess) { ?>
                            <option value="<?= e($code) ?>"<?= (string) $vehicle['category'] === (string) $code ? ' selected' : '' ?>><?= e($code) ?><?= $code === 'VIP' ? ' (Price on Request)' : ' — excess $' . e(number_format($excess)) ?></option>
<?php } ?>
                        </select>
                    </label>
                    <label>Seats <input type="number" name="people" value="<?= e($vehicle['people']) ?>" min="1" max="99" required></label>
                    <label>1-day price (US$) <input type="number" name="price_day" value="<?= e($money($vehicle['price_day'])) ?>" min="0" step="0.01"></label>
                    <label>2+ days, low season, per day (US$) <input type="number" name="price_twoday_low" value="<?= e($money($vehicle['price_twoday_low'])) ?>" min="0" step="0.01"></label>
                    <label>2+ days, high season, per day (US$) <input type="number" name="price_twoday_high" value="<?= e($money($vehicle['price_twoday_high'])) ?>" min="0" step="0.01"></label>
                    <label>Insurance per day (US$) <input type="number" name="insurance" value="<?= e($vehicle['insurance']) ?>" min="0" max="127" step="1"></label>
                </div>
                <p class="muted">A rental of 1 day pays the 1-day price; 2 days or more pay the low or high 2+ day rate for each day, by its season (<a href="/admin/prices">Prices &amp; seasons</a>). The home page shows the 1-day and the high-season 2+ day price. VIP vehicles have no price: leave the prices empty.</p>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="showing" value="1"<?= $check('showing') ?>> Shown on the site</label>
                    <label class="check"><input type="checkbox" name="4wd" value="1"<?= $check('4wd') ?>> 4-wheel drive</label>
                    <label class="check"><input type="checkbox" name="manual" value="1"<?= $check('manual') ?>> Manual</label>
                </div>
            </div>
            <div class="photo-field">
                <span class="label">Photo</span>
                <img class="photo-preview" src="<?= e(vehicle_image_url($vehicle)) ?>" alt="" data-preview-for="photo">
                <label class="file-button">Choose a new photo
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/avif">
                </label>
                <span class="muted">JPEG, PNG, WebP or AVIF. A vehicle on a white background, about twice as wide as it is high, looks best.</span>
            </div>
        </div>
        <button type="submit"><?= $isNew ? 'Add vehicle' : 'Save' ?></button>
    </form>
</section>
<?php if (!$isNew) { ?>
<section class="card danger-zone">
    <h2>Delete this vehicle</h2>
    <p class="muted">Deletes it for good; its past requests keep its name. To only take it off the site, untick "Shown on the site" instead.</p>
    <form method="post" action="/admin/vehicles/<?= e($vehicle['id']) ?>/delete" data-confirm="Delete <?= e($vehicle['vehicle']) ?>? This cannot be undone.">
        <?= csrf_field() ?><button type="submit" class="danger">Delete vehicle</button>
    </form>
</section>
<?php } ?>
