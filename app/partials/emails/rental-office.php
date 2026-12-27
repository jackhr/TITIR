<?php
/** The request emailed to the office (reply to it to answer the customer). @var array $r from rental_request_find() */
$font = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
ob_start();
?>
<p><strong><?= e($r['name']) ?></strong> has submitted a rental request (#<?= e($r['id']) ?>).</p>
<h2 style="color:#b12222;font-size:18px;margin-top:30px;<?= $font ?>">Reservation Details</h2>
<?php include __DIR__ . '/_rental-details.php'; ?>
<p style="margin-top:30px;">Please follow up with the client to confirm their booking and provide instructions. Reply to this email to answer them.
Every request is also listed in the admin: <a href="<?= e(url('/admin/requests/' . $r['id'])) ?>" style="color:#b12222"><?= e(url('/admin/requests/' . $r['id'])) ?></a></p>
<?php
$body = (string) ob_get_clean();
$heading = 'New Rental Request Received';
include __DIR__ . '/_rental-frame.php';
