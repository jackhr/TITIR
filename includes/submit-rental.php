<?php

include_once("./env.php");

if (trim($_POST['v']) != '') $vehicle = $_POST['v'];
else $errors .= 'No Vehicle';

if (trim($_POST['fromdate']) != '') {
    $fromDate = DateTime::createFromFormat('m/d/Y', $_POST['fromdate']);
    $fromDate = date_format($fromDate, 'l j F, Y');
} else $errors .= 'No From Date';
if (trim($_POST['todate']) != '') {
    $toDate = DateTime::createFromFormat('m/d/Y', $_POST['todate']);
    $toDate = date_format($toDate, 'l j F, Y');
} else $errors .= 'No to Date';

if (trim($_POST['pickuploc']) != '') $pickupLoc = $_POST['pickuploc'];
else $errors .= 'No Pickup Location';
$pickupLocDetails = $_POST['pickuplocairportdetails'] . ' - ' . $_POST['pickuplochoteldetails'] . ' - ' . $_POST['pickuplocotherdetails'];
if (trim($_POST['name']) != '') $name = $_POST['name'];
else $errors .= 'No Name';
if (trim($_POST['email']) != '') $email = $_POST['email'];
else $errors .= 'No Email';
if (trim($_POST['phone']) != '') $phone = $_POST['phone'];
else $errors .= 'No Phone';

if (trim($_POST['licensenum']) != '') $licenseNum = $_POST['licensenum'];
else $errors .= 'No License Number';
if (trim($_POST['licenseexp']) != '') {
    $licenseExp = DateTime::createFromFormat('m/d/Y', $_POST['licenseexp']);
    $licenseExp = date_format($licenseExp, 'j F, Y');
} else $errors .= 'No License Expiration Date';

$insurance = $_POST['insurance'];
$childSeat = $_POST['childseat'];
$gps = $_POST['gps'];

$quote = $_POST['quote'];

$subject = '';
if ($errors == '') {
    $message = "
{$name} has sent a request for a rental vehicle. Details below:

Name: {$name}
Email: {$email}
Phone #: {$phone}

Vehicle: {$vehicle}
From: {$fromDate}
Until: {$toDate}

Pickup Location: {$pickupLoc}
Pickup Location Details: {$pickupLocDetails}

License Number: {$licenseNum}
License Expiration Date: {$licenseExp}

Insurance: " . ($insurance == 'Yes' ? "Yes" : "No") . "
Child Seat: " . ($childSeat == 'Yes' ? "Yes" : "No") . "
GPS: " . ($gps == 'Yes' ? "Yes" : "No") . "

Quoted Price: \${$quote}
";

    $mail = mail(
        $email_str,
        "New Car Rental Request from Titi Website",
        $message,
        "From: request@titirentacarantigua.com\r\nReply-To: $email"
    );
    if ($mail === FALSE) {
        echo 'Mail Error';
    } else {
        echo 'Success';
    }
} else {
    echo $errors;
}
