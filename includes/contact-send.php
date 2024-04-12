<?php

$validate = $_POST['h826r2whj4fi_cjz8jxs2zuwahhhk6'];
if ($validate != '') echo "Error";
$first_name = $_POST['firstname'];
$last_name = $_POST['lastname'];
$email = $_POST['email'];
$country = $_POST['country'];
$page_title = $_POST['pagetitle'];
$message_post = $_POST['message'];


$to = "titi@candw.ag,removed@example.invalid,jrainey@tropicalstudios.com";

$subject = "Someone has contacted you from TitiRentACarAntigua.com";

$headers  = "From: Titi Website Enquiry";
$headers .= "\r\nReply-To: $email";

$message = "
$first_name has contacted you from TitiRentACarAntigua.com

Name:
$first_name $last_name

Email:
$email

Country:
$country

Message:
$message_post

";

mail($to, $subject, $message, $headers);

echo "SUCCESS";
