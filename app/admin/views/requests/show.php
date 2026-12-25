<?php
/** @var array<string,mixed> $r the request, with add_ons_list @var array<string,mixed>|null $vehicle the vehicle now (null if deleted) */
$vip = (int) $r['is_vip'] === 1;
$days = (int) $r['days'];
$money = static fn (mixed $v): string => 'US$' . vehicle_price($v);
$status = (string) $r['status'];
?>
<p><a href="/admin/requests">← All requests</a></p>
<section class="card">
    <div class="card-head">
        <h1>Request #<?= e($r['id']) ?>: <?= e($r['name']) ?></h1>
        <span class="badge <?= e(['new' => 'new', 'confirmed' => 'ok', 'cancelled' => 'off'][$status] ?? '') ?>"><?= e(REQUEST_STATUSES[$status] ?? $status) ?></span>
    </div>
    <p class="muted">Sent <?= e(date('l j F Y, g:i a', strtotime((string) $r['created_at']))) ?><?php if ($r['status_changed_at'] !== null) { ?> · marked <?= e(strtolower(REQUEST_STATUSES[$status] ?? $status)) ?> <?= e(date('j F Y, g:i a', strtotime((string) $r['status_changed_at']))) ?><?php } ?>.</p>

    <div class="columns">
        <div>
            <h2>Rental</h2>
            <dl>
                <dt>Vehicle</dt><dd><?= e($r['vehicle_name']) ?><?= $vip ? ' <span class="badge vip">VIP</span>' : ' <span class="muted">(class ' . e($r['vehicle_category']) . ')</span>' ?><?php if ($vehicle !== null) { ?><br><a href="/admin/vehicles/<?= e($vehicle['id']) ?>" class="muted">the vehicle now</a><?php } ?></dd>
                <dt>Pick up</dt><dd><?= e(request_long_date((string) $r['pickup_date'])) ?></dd>
                <dt>Return</dt><dd><?= e(request_long_date((string) $r['return_date'])) ?></dd>
                <dt>Length</dt><dd><?= e($days) ?> day<?= $days === 1 ? '' : 's' ?><?php if (!$vip && $days > 1) { ?> <span class="muted">(<?= e($r['low_days']) ?> low season, <?= e($r['high_days']) ?> high season)</span><?php } ?></dd>
                <dt>Pick-up location</dt><dd><?= e($r['pickup_location']) ?><?= $r['pickup_details'] !== '' ? '<br><span class="muted">' . e($r['pickup_details']) . '</span>' : '' ?></dd>
            </dl>
        </div>
        <div>
            <h2>Customer</h2>
            <dl>
                <dt>Name</dt><dd><?= e($r['name']) ?></dd>
                <dt>Email</dt><dd><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
                <dt>Phone</dt><dd><a href="tel:<?= e(preg_replace('/[^\d+]/', '', (string) $r['phone'])) ?>"><?= e($r['phone']) ?></a></dd>
<?php if (!$vip) { ?>
                <dt>Driver's licence</dt><dd><?= e($r['license_number'] !== '' ? $r['license_number'] : '—') ?><?= $r['license_expiry'] !== null ? '<br><span class="muted">expires ' . e(request_long_date((string) $r['license_expiry'])) . '</span>' : '' ?></dd>
<?php } ?>
            </dl>
        </div>
    </div>

    <h2>Quote</h2>
<?php if ($vip) { ?>
    <p>Price on Request: VIP vehicles are priced by the office.</p>
<?php } else { ?>
    <table>
        <thead><tr><th>Item</th><th>Rate</th><th>Subtotal</th></tr></thead>
        <tbody>
            <tr><td><?= e($r['vehicle_name']) ?>, <?= e($days) ?> day<?= $days === 1 ? '' : 's' ?></td><td><?= e(request_rate_text($r)) ?></td><td><?= e($money($r['vehicle_total'])) ?></td></tr>
<?php if ((int) $r['insurance'] === 1) { ?>
            <tr><td>Insurance</td><td><?= e($money($r['insurance_per_day'])) ?> per day</td><td><?= e($money((float) $r['insurance_per_day'] * $days)) ?></td></tr>
<?php } ?>
<?php foreach ($r['add_ons_list'] as $a) { ?>
            <tr><td><?= e($a['name'] ?? '') ?></td><td><?= e($money($a['price_per_day'] ?? 0)) ?> per day</td><td><?= e($money((float) ($a['price_per_day'] ?? 0) * $days)) ?></td></tr>
<?php } ?>
            <tr><td colspan="2"><strong>Quoted total</strong> <span class="muted">(prices when it was sent)</span></td><td><strong><?= e($money($r['total'])) ?></strong></td></tr>
        </tbody>
    </table>
<?php if ((int) $r['insurance'] !== 1) { ?>
    <p class="muted">No insurance chosen.</p>
<?php } ?>
<?php } ?>

    <form method="post" action="/admin/requests/<?= e($r['id']) ?>/status" class="actions-row status-form">
        <?= csrf_field() ?>
        <span class="muted">Mark as:</span>
<?php foreach (REQUEST_STATUSES as $key => $label) { ?>
        <button type="submit" name="status" value="<?= e($key) ?>" class="<?= $key === 'cancelled' ? 'secondary' : '' ?><?= $key === $status ? ' is-current' : '' ?>"<?= $key === $status ? ' disabled' : '' ?>><?= e($label) ?></button>
<?php } ?>
    </form>
</section>
