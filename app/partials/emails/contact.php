<?php
/**
 * A contact form message, emailed to the office (the old site's plain message, laid out as a table).
 * @var string $first @var string $last @var string $email @var string $country @var string $message
 */
$font = 'font-family:Helvetica,Arial,sans-serif;';
$rows = [
    ['Name', e($first . ' ' . $last)],
    ['Email', '<a href="mailto:' . e($email) . '" style="color:#b12222">' . e($email) . '</a>'],
    ['Country', e($country)],
    ['Message', nl2br(e($message))],
];
?>
<div style="<?= $font ?>color:#333;font-size:15px;line-height:1.5">
    <p style="margin:0 0 16px"><b><?= e($first) ?></b> has contacted you from TitiRentACarAntigua.com</p>
    <table cellspacing="0" cellpadding="8" style="border-collapse:collapse;<?= $font ?>font-size:15px">
<?php foreach ($rows as [$label, $value]) { ?>
        <tr><th align="left" valign="top" style="padding:8px 16px 8px 0;color:#777;font-weight:normal;border-bottom:1px solid #eee"><?= e($label) ?></th><td style="padding:8px 0;border-bottom:1px solid #eee"><?= $value ?></td></tr>
<?php } ?>
    </table>
    <p style="margin:20px 0 0;color:#777;font-size:13px">Sent from the contact form on <?= e(parse_url(url('/'), PHP_URL_HOST) ?: 'the website') ?>. Reply to this email to answer.</p>
</div>
