<?php
/**
 * @var list<array{id:int,start:string,end:string,label:string}> $seasons
 * @var list<array{code:string,excess:int|string,vehicles:int|string}> $categories
 * @var list<array{code:string,vehicles:int|string}> $unknown classes used by vehicles but not set up here
 * @var list<array<string,mixed>> $addOns
 */
?>
<section class="card wide-ish">
    <h1>Prices &amp; seasons</h1>
    <p class="muted">Each vehicle's own prices and insurance are on its page under <a href="/admin/vehicles">Vehicles</a>. These settings apply to every vehicle. Change a row and press Save on that row.</p>

    <h2>Low seasons</h2>
    <p class="muted">The same dates every year, first and last day included, written month-day (06-01 is 1 June). On a rental of 2 days or more, each day in a low season pays the vehicle's low-season 2+ day rate; every other day pays the high-season rate.</p>
<?php if ($seasons === []) { ?>
    <p class="muted">No low seasons: every day pays the high-season rate.</p>
<?php } else { ?>
    <ul class="sort-list price-list">
<?php foreach ($seasons as $s) { ?>
        <li>
            <form method="post" action="/admin/prices/seasons/<?= e($s['id']) ?>" class="edit-row">
                <?= csrf_field() ?>
                <input type="text" class="short" name="start" value="<?= e($s['start']) ?>" maxlength="5" pattern="\d{1,2}[\-\/.]\d{1,2}" aria-label="First day (MM-DD)" required>
                <span aria-hidden="true">to</span>
                <input type="text" class="short" name="end" value="<?= e($s['end']) ?>" maxlength="5" pattern="\d{1,2}[\-\/.]\d{1,2}" aria-label="Last day (MM-DD)" required>
                <input type="text" name="label" value="<?= e($s['label']) ?>" maxlength="60" placeholder="Name (only shown here)" aria-label="Name">
                <span class="season-days"><?= e(season_label($s)) ?></span>
                <button type="submit" class="small">Save</button>
            </form>
            <form method="post" action="/admin/prices/seasons/<?= e($s['id']) ?>/delete" class="inline" data-confirm="Delete the low season <?= e(season_label($s)) ?>? Those days will pay the high-season rate.">
                <?= csrf_field() ?><button type="submit" class="danger small">Delete</button>
            </form>
        </li>
<?php } ?>
    </ul>
<?php } ?>
    <form method="post" action="/admin/prices/seasons" class="edit-row add">
        <?= csrf_field() ?>
        <input type="text" class="short" name="start" maxlength="5" placeholder="06-01" pattern="\d{1,2}[\-\/.]\d{1,2}" aria-label="First day (MM-DD)" required>
        <span aria-hidden="true">to</span>
        <input type="text" class="short" name="end" maxlength="5" placeholder="07-14" pattern="\d{1,2}[\-\/.]\d{1,2}" aria-label="Last day (MM-DD)" required>
        <input type="text" name="label" maxlength="60" placeholder="Name (optional)" aria-label="Name">
        <button type="submit" class="small">Add a low season</button>
    </form>
</section>

<section class="card wide-ish">
    <h2>Insurance classes and excess</h2>
    <p class="muted">Every vehicle has a class. With the insurance option the rental form says the customer is covered "for damage in excess of" the class's amount. A vehicle in class VIP has no price ("Price on Request") and no insurance option. A class can be deleted once no vehicle uses it.</p>
<?php if ($unknown !== []) { ?>
    <p class="flash flash-error">Used by vehicles but not set up here (the form shows an excess of $1,500 for these): <?= e(implode(', ', array_map(static fn (array $u): string => $u['code'] . ' (' . $u['vehicles'] . ')', $unknown))) ?>. Add the class below.</p>
<?php } ?>
    <ul class="sort-list price-list">
<?php foreach ($categories as $c) { $used = (int) $c['vehicles']; ?>
        <li>
            <form method="post" action="/admin/prices/classes/<?= e(rawurlencode((string) $c['code'])) ?>" class="edit-row">
                <?= csrf_field() ?>
                <span class="code"><?= e($c['code']) ?></span>
<?php if ($c['code'] === 'VIP') { ?>
                <span class="grow muted">Price on Request, no insurance</span>
                <input type="hidden" name="excess" value="<?= e($c['excess']) ?>">
<?php } else { ?>
                <label class="inline-label grow">Excess US$ <input type="number" class="short" name="excess" value="<?= e($c['excess']) ?>" min="0" max="1000000" step="1" required></label>
                <button type="submit" class="small">Save</button>
<?php } ?>
                <span class="muted"><?= e($used) ?> vehicle<?= $used === 1 ? '' : 's' ?></span>
            </form>
<?php if ($used === 0 && $c['code'] !== 'VIP') { ?>
            <form method="post" action="/admin/prices/classes/<?= e(rawurlencode((string) $c['code'])) ?>/delete" class="inline" data-confirm="Delete the class <?= e($c['code']) ?>?">
                <?= csrf_field() ?><button type="submit" class="danger small">Delete</button>
            </form>
<?php } ?>
        </li>
<?php } ?>
    </ul>
    <form method="post" action="/admin/prices/classes" class="edit-row add">
        <?= csrf_field() ?>
        <input type="text" class="short" name="code" maxlength="5" placeholder="Code B-3" pattern="[A-Za-z0-9\-]{1,5}" aria-label="Class code" required>
        <input type="number" class="short" name="excess" min="0" max="1000000" step="1" placeholder="Excess" aria-label="Excess (US$)" required>
        <button type="submit" class="small">Add a class</button>
    </form>
</section>

<section class="card wide-ish">
    <h2>Add-ons</h2>
    <p class="muted">Extras the customer can tick on the rental form, charged per day, in this order. Drag ⠿ to reorder (it saves by itself). Untick "Offered" to take one off the form without deleting it.</p>
    <form method="post" action="/admin/prices/add-ons/order" id="add-on-order-form" hidden><?= csrf_field() ?></form>
<?php if ($addOns !== []) { ?>
    <ol class="sort-list price-list" data-sortable data-order-form="add-on-order-form">
<?php foreach ($addOns as $a) { ?>
        <li data-id="<?= e($a['id']) ?>">
            <button type="button" class="drag-handle" aria-label="Move <?= e($a['name']) ?> (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <form method="post" action="/admin/prices/add-ons/<?= e($a['id']) ?>" class="edit-row">
                <?= csrf_field() ?>
                <input type="text" name="name" value="<?= e($a['name']) ?>" maxlength="60" aria-label="Name" required>
                <label class="inline-label">US$ <input type="number" class="short" name="price_per_day" value="<?= e(vehicle_price($a['price_per_day'])) ?>" min="0" max="100000" step="0.01" aria-label="Price per day (US$)" required> per day</label>
                <label class="check"><input type="checkbox" name="showing" value="1"<?= (int) $a['showing'] === 1 ? ' checked' : '' ?>> Offered</label>
                <button type="submit" class="small">Save</button>
            </form>
            <form method="post" action="/admin/prices/add-ons/<?= e($a['id']) ?>/delete" class="inline" data-confirm="Delete <?= e($a['name']) ?>? Past requests keep it.">
                <?= csrf_field() ?><button type="submit" class="danger small">Delete</button>
            </form>
        </li>
<?php } ?>
    </ol>
<?php } else { ?>
    <p class="muted">No add-ons: the rental form only offers insurance.</p>
<?php } ?>
    <form method="post" action="/admin/prices/add-ons" class="edit-row add">
        <?= csrf_field() ?>
        <input type="text" name="name" maxlength="60" placeholder="Name, e.g. Child Seat" aria-label="Name" required>
        <input type="number" class="short" name="price_per_day" min="0" max="100000" step="0.01" placeholder="$ per day" aria-label="Price per day (US$)" required>
        <button type="submit" class="small">Add at the end</button>
    </form>
</section>
