<?php
// helpers.php

function formatDate($dateString, $inputFormat = 'm/d/Y', $outputFormat = 'l, j F Y')
{
    if (!$dateString) return '';
    $dateObj = DateTime::createFromFormat($inputFormat, $dateString);
    return $dateObj ? date_format($dateObj, $outputFormat) : '';
}

function makeYesNo($value)
{
    return ($value === 'Yes' || $value === '1' || strtolower($value) === 'yes') ? 'Yes' : 'No';
}

/* ------------------------------
   CLIENT EMAIL (to customer)
--------------------------------*/
function buildClientEmailBody($data)
{
    $fontFamily = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
    extract($data);

    return '
    <div style="background-color:#f7f7f7;margin:0;padding:70px 0;width:100%">
        <table cellpadding="0" cellspacing="0" width="600" style="margin:auto;background-color:#ffffff;border:1px solid #dedede;border-radius:3px;">
            <tr>
                <td align="center" style="background-color:#b12222;color:#ffffff;padding:36px 48px;border-radius:3px 3px 0 0;">
                    <h1 style="' . $fontFamily . 'font-size:28px;font-weight:400;margin:0;">Thank You for Your Rental Request</h1>
                </td>
            </tr>
            <tr>
                <td style="padding:40px;">
                    <div style="' . $fontFamily . 'font-size:14px;color:#444;line-height:1.6;">
                        <p>Hi <strong>' . htmlspecialchars($name) . '</strong>,</p>
                        <p>We’ve received your request for a rental vehicle and our team is reviewing the details. We’ll confirm your booking shortly!</p>

                        <h2 style="color:#b12222;font-size:18px;margin-top:30px;">Your Reservation Details</h2>
                        ' . buildDetailsTable($data) . '

                        <p style="margin-top:40px;text-align:center;">We’ll contact you soon to finalize your booking and provide pickup instructions.</p>
                        <p style="text-align:center;">Thank you for choosing <strong>Titi Rent A Car</strong>!</p>
                    </div>
                </td>
            </tr>
        </table>
        ' . emailFooter($fontFamily) . '
    </div>';
}

/* ------------------------------
   ADMIN EMAIL (internal use)
--------------------------------*/
function buildAdminEmailBody($data)
{
    $fontFamily = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
    extract($data);

    return '
    <div style="background-color:#f7f7f7;margin:0;padding:70px 0;width:100%">
        <table cellpadding="0" cellspacing="0" width="600" style="margin:auto;background-color:#ffffff;border:1px solid #dedede;border-radius:3px;">
            <tr>
                <td align="center" style="background-color:#b12222;color:#ffffff;padding:36px 48px;border-radius:3px 3px 0 0;">
                    <h1 style="' . $fontFamily . 'font-size:26px;font-weight:500;margin:0;">New Rental Request Received</h1>
                </td>
            </tr>
            <tr>
                <td style="padding:40px;">
                    <div style="' . $fontFamily . 'font-size:14px;color:#444;line-height:1.6;">
                        <p><strong>' . htmlspecialchars($name) . '</strong> has submitted a rental request.</p>
                        <h2 style="color:#b12222;font-size:18px;margin-top:30px;">Reservation Details</h2>
                        ' . buildDetailsTable($data) . '
                        <p style="margin-top:40px;">Please follow up with the client to confirm their booking and provide instructions.</p>
                    </div>
                </td>
            </tr>
        </table>
        ' . emailFooter($fontFamily) . '
    </div>';
}

/* ------------------------------
   SHARED TABLE BUILDER
--------------------------------*/
function buildDetailsTable($data)
{
    extract($data);
    $is_vip = false;
    if (isset($vehicleDetails)) {
        $is_vip = ($vehicleDetails['category'] === 'VIP');
    }
    return '
    <table cellpadding="6" cellspacing="0" border="1" width="100%" style="border-collapse:collapse;border:1px solid #e5e5e5;font-size:13px;margin-bottom:20px;">
        <tbody>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Vehicle</th><td style="padding:10px;">' . htmlspecialchars($vehicle) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">From</th><td style="padding:10px;">' . htmlspecialchars($fromDate) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Until</th><td style="padding:10px;">' . htmlspecialchars($toDate) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Pickup Location</th><td style="padding:10px;">' . htmlspecialchars($pickupLoc) . '<br><i>' . htmlspecialchars($pickupLocDetails) . '</i></td></tr>' .
        ($is_vip ? '' : '<tr><th align="left" style="background:#f1f1f1;padding:10px;">Quoted Price</th><td style="padding:10px;font-weight:bold;">USD $' . htmlspecialchars($quote) . '</td></tr>') . '
        </tbody>
    </table>

    <h3 style="color:#b12222;font-size:16px;">Driver Information</h3>
    <table cellpadding="6" cellspacing="0" border="1" width="100%" style="border-collapse:collapse;border:1px solid #e5e5e5;font-size:13px;margin-bottom:20px;">
        <tbody>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Full Name</th><td style="padding:10px;">' . htmlspecialchars($name) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Email</th><td style="padding:10px;"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Phone</th><td style="padding:10px;"><a href="tel:' . htmlspecialchars($phone) . '">' . htmlspecialchars($phone) . '</a></td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">License Number</th><td style="padding:10px;">' . htmlspecialchars($licenseNum) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">License Expiry</th><td style="padding:10px;">' . htmlspecialchars($licenseExp) . '</td></tr>
        </tbody>
    </table>

    <h3 style="color:#b12222;font-size:16px;">Add-ons</h3>
    <table cellpadding="6" cellspacing="0" border="1" width="100%" style="border-collapse:collapse;border:1px solid #e5e5e5;font-size:13px;">
        <tbody>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Collision Insurance</th><td style="padding:10px;">' . makeYesNo($insurance) . '</td></tr>
            <tr><th align="left" style="background:#f1f1f1;padding:10px;">Child Seat</th><td style="padding:10px;">' . makeYesNo($childSeat) . '</td></tr>
        </tbody>
    </table>';
}

/* ------------------------------
   EMAIL FOOTER
--------------------------------*/
function emailFooter($fontFamily)
{
    return '
    <table width="600" cellpadding="10" cellspacing="0" style="margin:auto;text-align:center;font-size:12px;color:#888;' . $fontFamily . '">
        <tr>
            <td>
                <p>Titi Rent A Car</p>
                <p><a href="https://www.titirentacarantigua.com/" target="_blank" style="color:#b12222;">www.titirentacarantigua.com</a></p>
            </td>
        </tr>
    </table>';
}

/* ------------------------------
   SENDER FUNCTION
--------------------------------*/
function sendHtmlEmail($to, $subject, $body, $replyTo)
{
    $headers  = "From: Titi Rent A Car <request@titirentacarantigua.com>\r\n";
    $headers .= "Reply-To: $replyTo\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    return mail($to, $subject, $body, $headers);
}
