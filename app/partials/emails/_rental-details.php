<?php
/**
 * The details tables in both rental request emails (the old site's layout: vehicle and dates, driver, add-ons).
 * @var array $r a rental_requests row from rental_request_find()
 */
$font = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
$th = 'background:#f1f1f1;padding:10px;text-align:left;font-weight:bold;width:38%;';
$td = 'padding:10px;';
$table = 'border-collapse:collapse;border:1px solid #e5e5e5;font-size:13px;margin-bottom:20px;width:100%;' . $font;
$h3 = 'color:#b12222;font-size:16px;margin:24px 0 10px;' . $font;
$vip = (int) $r['is_vip'] === 1;
$pickupLine = e($r['pickup_location']) . ($r['pickup_details'] !== '' ? '<br><i>' . e($r['pickup_details']) . '</i>' : '');
$days = (int) $r['days'];
$rows = [
    ['Vehicle', e($r['vehicle_name'])],
    ['From', e(request_long_date($r['pickup_date']))],
    ['Until', e(request_long_date($r['return_date']))],
    ['Rental length', $days . ' day' . ($days === 1 ? '' : 's')],
    ['Pickup Location', $pickupLine],
];
if ($vip) {
    $rows[] = ['Price', 'Price on Request'];
} else {
    $rows[] = ['Price per day', e(request_rate_text($r))];
    $rows[] = ['Quoted Price', '<b>USD $' . e(vehicle_price($r['total'])) . '</b>'];
}
$driver = [
    ['Full Name', e($r['name'])],
    ['Email', '<a href="mailto:' . e($r['email']) . '" style="color:#b12222">' . e($r['email']) . '</a>'],
    ['Phone', '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', (string) $r['phone'])) . '" style="color:#b12222">' . e($r['phone']) . '</a>'],
];
if (!$vip) {
    $driver[] = ['License Number', e($r['license_number'])];
    $driver[] = ['License Expiry', e($r['license_expiry'] ? (DateTimeImmutable::createFromFormat('!Y-m-d', $r['license_expiry']) ?: new DateTimeImmutable())->format('j F Y') : '')];
}
$extras = [];
if (!$vip) {
    $extras[] = ['Collision Insurance', (int) $r['insurance'] === 1 ? 'Yes – $' . e(vehicle_price($r['insurance_per_day'])) . ' per day' : 'No'];
}
foreach ($r['add_ons_list'] as $addOn) {
    $extras[] = [e($addOn['name']), 'Yes – $' . e(vehicle_price($addOn['price_per_day'])) . ' per day'];
}
if ($extras === []) {
    $extras[] = ['Add-ons', 'None'];
}
$render = static function (array $rows) use ($th, $td, $table): string {
    $html = '<table cellpadding="6" cellspacing="0" border="1" width="100%" style="' . $table . '"><tbody>';
    foreach ($rows as [$label, $value]) {
        $html .= '<tr><th align="left" style="' . $th . '">' . $label . '</th><td style="' . $td . '">' . $value . '</td></tr>';
    }
    return $html . '</tbody></table>';
};
?>
<?= $render($rows) ?>
<h3 style="<?= $h3 ?>">Driver Information</h3>
<?= $render($driver) ?>
<h3 style="<?= $h3 ?>">Add-ons</h3>
<?= $render($extras) ?>
