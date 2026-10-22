<?php

include_once("connection.php");
include_once("helpers.php");

$errors = '';
$data = [];

// query sql to get vehicle data
// connection.php already defines $con as $con = mysqli_connect($hostname, $username, $password, $database);
$vehicleName = trim($_POST['v'] ?? '');
if ($vehicleName) {
    if ($result = mysqli_query($con, "SELECT * FROM vehicles WHERE vehicle = '" . mysqli_real_escape_string($con, $vehicleName) . "' LIMIT 1")) {
        if ($vehicle = mysqli_fetch_assoc($result)) {
            $data['vehicleDetails'] = $vehicle;
        } else {
            $errors .= "Invalid Vehicle Selected<br>";
        }
    } else {
        $errors .= "Database Error<br>";
    }
} else {
    $errors .= "Missing Vehicle<br>";
}

// --- Collect and Validate ---
$data['vehicle'] = trim($_POST['v'] ?? '') ?: ($errors .= "Missing Vehicle<br>");
$data['fromDate'] = formatDate($_POST['fromdate'] ?? '') ?: ($errors .= "Missing From Date<br>");
$data['toDate'] = formatDate($_POST['todate'] ?? '') ?: ($errors .= "Missing To Date<br>");
$data['pickupLoc'] = trim($_POST['pickuploc'] ?? '') ?: ($errors .= "Missing Pickup Location<br>");
$data['pickupLocDetails'] = trim(($_POST['pickuplocairportdetails'] ?? '') . ' ' . ($_POST['pickuplochoteldetails'] ?? '') . ' ' . ($_POST['pickuplocotherdetails'] ?? ''));
$data['name'] = trim($_POST['name'] ?? '') ?: ($errors .= "Missing Name<br>");
$data['email'] = trim($_POST['email'] ?? '') ?: ($errors .= "Missing Email<br>");
$data['phone'] = trim($_POST['phone'] ?? '') ?: ($errors .= "Missing Phone<br>");
$data['licenseNum'] = trim($_POST['licensenum'] ?? '') ?: ($errors .= "Missing License Number<br>");
$data['licenseExp'] = formatDate($_POST['licenseexp'] ?? '', 'm/d/Y', 'j F Y') ?: ($errors .= "Missing License Expiration Date<br>");
$data['insurance'] = $_POST['insurance'] ?? 'No';
$data['childSeat'] = $_POST['childseat'] ?? 'No';
$data['gps'] = $_POST['gps'] ?? 'No';
$data['quote'] = $_POST['quote'] ?? '0';

// --- Send Emails ---
if ($errors == '') {
    // Client email
    $clientBody = buildClientEmailBody($data);
    sendHtmlEmail($data['email'], "Your Rental Request Confirmation – Titi Rent A Car", $clientBody, "titirentacarantigua@gmail.com, titirentals268@gmail.com, jrainey@tropicalstudios.com");

    // Admin email
    $adminBody = buildAdminEmailBody($data);
    $adminSent = sendHtmlEmail("titirentacarantigua@gmail.com, titirentals268@gmail.com, jrainey@tropicalstudios.com", "New Rental Request from " . $data['name'], $adminBody, $data['email']);

    echo $adminSent ? 'Success' : 'Mail Error';
} else {
    echo $errors;
}
