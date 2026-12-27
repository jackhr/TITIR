<?php
/** @var list<array<string,mixed>> $all every vehicle (shown first) @var list<array<string,mixed>> $vip the shown VIP vehicles, in order */
$price = static fn (mixed $p): string => (float) $p > 0 ? '$' . e(vehicle_price($p)) : '<span class="muted">—</span>';
$shown = count(array_filter($all, static fn (array $v): bool => (int) $v['showing'] === 1));
?>
<section class="card">
    <div class="card-head">
        <h1>Vehicles</h1>
        <a class="button" href="/admin/vehicles/new">Add a vehicle</a>
    </div>
    <p class="muted"><?= e($shown) ?> of <?= e(count($all)) ?> shown on the site. The rental vehicles are listed cheapest first (by the 1-day price); the VIP vehicles come after, in the order set below. Greyed-out rows are hidden. Click a name to edit it, or a column heading to sort.</p>
    <table data-sort-table="vehicles">
        <thead><tr>
            <th></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="1">Vehicle</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="2">Type</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="3">Class</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="4" data-type="number">1 day</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="5" data-type="number">2+ days low</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="6" data-type="number">2+ days high</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="7" data-type="number">Insurance</button></th>
            <th>Shown</th>
        </tr></thead>
        <tbody>
<?php foreach ($all as $v) { $isVip = vehicle_is_vip($v); ?>
            <tr class="<?= (int) $v['showing'] === 1 ? '' : 'is-off' ?>">
                <td><img class="thumb" src="<?= e(vehicle_image_url($v)) ?>" alt=""></td>
                <td><a href="/admin/vehicles/<?= e($v['id']) ?>"><?= e($v['vehicle']) ?></a><br><span class="muted"><?= e($v['people']) ?> seats · <?= $v['4wd'] ? '4WD' : '2WD' ?> · <?= $v['manual'] ? 'manual' : 'automatic' ?></span></td>
                <td><?= e(ucfirst((string) $v['type'])) ?></td>
                <td><?= $isVip ? '<span class="badge vip">VIP</span>' : e($v['category']) ?></td>
<?php if ($isVip) { ?>
                <td data-sort-value="0" class="muted">On request</td>
                <td data-sort-value="0" class="muted">—</td>
                <td data-sort-value="0" class="muted">—</td>
                <td data-sort-value="0" class="muted">—</td>
<?php } else { ?>
                <td data-sort-value="<?= e((float) $v['price_day']) ?>"><?= $price($v['price_day']) ?></td>
                <td data-sort-value="<?= e((float) $v['price_twoday_low']) ?>"><?= $price($v['price_twoday_low']) ?></td>
                <td data-sort-value="<?= e((float) $v['price_twoday_high']) ?>"><?= $price($v['price_twoday_high']) ?></td>
                <td data-sort-value="<?= e((int) $v['insurance']) ?>"><?= $price($v['insurance']) ?></td>
<?php } ?>
                <td><?= (int) $v['showing'] === 1 ? '<span class="badge ok">Shown</span>' : '<span class="badge off">Hidden</span>' ?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>VIP order</h2>
    <p class="muted">The VIP vehicles shown on the site ("Price on Request"), in this order after the rental vehicles. Drag ⠿ to reorder (or focus it and use the arrow keys); it saves by itself.</p>
    <form method="post" action="/admin/vehicles/vip-order" id="vip-order-form" hidden><?= csrf_field() ?></form>
<?php if ($vip === []) { ?>
    <p class="muted">No VIP vehicles are shown. A vehicle is VIP when its class is VIP.</p>
<?php } else { ?>
    <ol class="sort-list" data-sortable data-order-form="vip-order-form">
<?php foreach ($vip as $i => $v) { ?>
        <li data-id="<?= e($v['id']) ?>">
            <button type="button" class="drag-handle" aria-label="Move <?= e($v['vehicle']) ?> (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <span class="pos"><?= e($i + 1) ?></span>
            <img class="thumb" src="<?= e(vehicle_image_url($v)) ?>" alt="" draggable="false">
            <span class="grow"><a href="/admin/vehicles/<?= e($v['id']) ?>"><?= e($v['vehicle']) ?></a><br><span class="muted"><?= e($v['people']) ?> seats</span></span>
        </li>
<?php } ?>
    </ol>
<?php } ?>
</section>
