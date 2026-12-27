<?php
/** The confirmation emailed to the customer. @var array $r a rental_requests row from rental_request_find() */
$font = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
ob_start();
?>
<p>Hi <strong><?= e($r['name']) ?></strong>,</p>
<p>We’ve received your request for a rental vehicle and our team is reviewing the details. We’ll confirm your booking shortly!</p>
<h2 style="color:#b12222;font-size:18px;margin-top:30px;<?= $font ?>">Your Reservation Details</h2>
<?php include __DIR__ . '/_rental-details.php'; ?>
<p style="margin-top:30px;text-align:center;">This request is not a final booking: we’ll contact you soon to finalize your booking and provide pickup instructions.</p>
<p style="text-align:center;">Thank you for choosing <strong>Titi Rent A Car</strong>!</p>
<?php
$body = (string) ob_get_clean();
$heading = 'Thank You for Your Rental Request';
include __DIR__ . '/_rental-frame.php';
