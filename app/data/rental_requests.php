<?php

declare(strict_types=1);

use Core\Db;
use Core\Mail;
use Core\View;

/*
 * Rental requests from the rental form (/rental-form, sent as JSON to POST /api/rental-request by
 * public/assets/js/site.js). Each request is checked, priced on the server (app/data/pricing.php), stored in
 * rental_requests (admin → Requests) and emailed: a confirmation to the customer and the request to the office
 * (CONTACT_EMAIL), as the old site did. A request is not a booking: the office replies to confirm.
 */

/** Pick-up choices: value => the extra detail it asks for (field label / placeholder), or null for none. */
const PICKUP_LOCATIONS = [
    'Titi Rent-a-Car Office' => null,
    'Airport' => 'Flight # / Arrival Time',
    'Your Hotel' => 'Hotel Name',
    'Other' => 'Another Location',
];

const REQUEST_STATUSES = ['new' => 'New', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];

/** A Y-m-d date from the form, or null. */
function request_date(array $data, string $key): ?DateTimeImmutable
{
    $value = form_field($data, $key, 10);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value ? $date : null;
}

/**
 * Checks a rental request, prices it, stores it and sends the two emails.
 * @return array{0: ?int, 1: ?string} [request id, null] when stored and sent, or [null, message for the customer]
 */
function rental_request_submit(array $data, string $ip): array
{
    $vehicle = vehicle_by_slug(form_field($data, 'vehicle', 99));
    if ($vehicle === null) {
        return [null, 'Please choose a vehicle.'];
    }
    $vip = vehicle_is_vip($vehicle);
    $pickup = request_date($data, 'pickup');
    $return = request_date($data, 'return');
    $location = form_field($data, 'pickupLocation', 40);
    $details = form_field($data, 'pickupDetails', 200);
    $name = form_field($data, 'name', 120);
    $email = form_field($data, 'email', 190);
    $phone = form_field($data, 'phone', 30);
    $licenseNumber = form_field($data, 'licenseNumber', 60);
    $licenseExpiry = request_date($data, 'licenseExpiry');
    $insurance = !$vip && ($data['insurance'] ?? false) === true;
    $chosen = array_map('intval', is_array($data['addOns'] ?? null) ? $data['addOns'] : []);

    // The old site's rules, in its words.
    $today = new DateTimeImmutable('today');
    if ($pickup === null) {
        return [null, 'Choose a date to pick up your vehicle.'];
    }
    if ($pickup <= $today) {
        return [null, 'Earliest online pick up is tomorrow. Call us to pick up today.'];
    }
    if ($pickup > $today->modify('+3 years')) {
        return [null, 'Choose a pick up date within the next three years.'];
    }
    if ($return === null) {
        return [null, 'Choose a date to return your vehicle.'];
    }
    if ($return <= $pickup) {
        return [null, 'Your return date must be at least one day after pick up.'];
    }
    if ($return > $today->modify('+3 years')) {
        return [null, 'Choose a return date within the next three years.'];
    }
    if (!array_key_exists($location, PICKUP_LOCATIONS)) {
        return [null, 'Enter a location for pick up.'];
    }
    if (PICKUP_LOCATIONS[$location] === null) {
        $details = '';
    } elseif ($details === '') {
        return [null, ['Airport' => 'Please enter your flight #.', 'Your Hotel' => 'Please enter the hotel name.', 'Other' => 'Please enter your preferred pickup location.'][$location]];
    }
    if (mb_strlen($name) < 2) {
        return [null, 'Enter your name.'];
    }
    if (!Mail::isEmail($email)) {
        return [null, 'Enter a valid email.'];
    }
    if (!preg_match('/^\+?[0-9][0-9\s().-]{5,28}$/', $phone)) {
        return [null, 'Enter your phone number.'];
    }
    if (!$vip) {
        // A VIP vehicle comes with a chauffeur: no driving licence needed.
        if ($licenseNumber === '') {
            return [null, 'Enter your license number.'];
        }
        if ($licenseExpiry === null) {
            return [null, 'Choose a license expiration date.'];
        }
        if ($licenseExpiry <= $return) {
            return [null, 'Your license must be valid until car return.'];
        }
    } else {
        $licenseNumber = '';
        $licenseExpiry = null;
    }

    $addOns = array_values(array_filter(add_ons(), static fn (array $a): bool => in_array((int) $a['id'], $chosen, true)));
    $quote = rental_quote($vehicle, $pickup, $return, $insurance, $addOns);
    $addOnRecords = array_map(static fn (array $a): array => ['name' => (string) $a['name'], 'price_per_day' => (float) $a['price_per_day']], $addOns);

    $id = Db::transaction(static function () use ($vehicle, $vip, $pickup, $return, $quote, $location, $details, $name, $email, $phone, $licenseNumber, $licenseExpiry, $insurance, $addOnRecords, $ip): int {
        Db::exec(
            'INSERT INTO rental_requests (created_at, status, vehicle_id, vehicle_name, vehicle_category, is_vip, pickup_date, return_date,
                days, low_days, high_days, pickup_location, pickup_details, name, email, phone, license_number, license_expiry,
                insurance, insurance_per_day, add_ons, vehicle_total, add_ons_total, total, ip)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [date('Y-m-d H:i:s'), 'new', (int) $vehicle['id'], (string) $vehicle['vehicle'], (string) $vehicle['category'], $vip ? 1 : 0,
                $pickup->format('Y-m-d'), $return->format('Y-m-d'), $quote['days'], $quote['low_days'], $quote['high_days'],
                $location, $details, $name, $email, $phone, $licenseNumber, $licenseExpiry?->format('Y-m-d'),
                $insurance ? 1 : 0, $quote['insurance_per_day'], json_encode($addOnRecords, JSON_UNESCAPED_UNICODE),
                $quote['vehicle_total'], $quote['add_ons_total'], $quote['total'], mb_substr($ip, 0, 45)]
        );
        return Db::insertId();
    });

    $request = rental_request_find($id);
    $office = notify_addresses('requests');
    if ($office === []) {
        error_log('Rental request #' . $id . ': CONTACT_EMAIL is not set; stored but not emailed');
        return [$id, null];
    }
    $mail = static fn (string $view): string => View::render(BASE_PATH . '/app/partials/emails/' . $view . '.php', ['r' => $request]);
    $officeSent = Mail::send($office, 'New Rental Request from ' . $name, $mail('rental-office'), replyTo: $email);
    $customerSent = Mail::send($email, 'Your Rental Request Confirmation – Titi Rent A Car', $mail('rental-customer'), replyTo: $office[0]);
    if (!$officeSent || !$customerSent) {
        error_log('Rental request #' . $id . ': stored, but an email could not be sent (office ' . ($officeSent ? 'ok' : 'failed') . ', customer ' . ($customerSent ? 'ok' : 'failed') . ')');
    }
    if (!$officeSent) {
        // Stored, so the office can still see it in the admin; tell the customer to make sure.
        return [$id, 'Your request was saved, but we could not email it. Please call us on +1 (268) 460-1452 to make sure we have it.'];
    }
    return [$id, null];
}

function rental_request_find(int $id): ?array
{
    $row = Db::one('SELECT * FROM rental_requests WHERE id = ?', [$id]);
    if ($row !== null) {
        $row['add_ons_list'] = json_decode((string) $row['add_ons'], true) ?: [];
    }
    return $row;
}

/** "Saturday, 3 January 2027". */
function request_long_date(?string $ymd): string
{
    if ($ymd === null || $ymd === '') {
        return '';
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $ymd);
    return $date !== false ? $date->format('l, j F Y') : $ymd;
}

/** A request's price per day line, as the form showed it ("$45 per day", or the low/high split). */
function request_rate_text(array $r): string
{
    if ((int) $r['is_vip'] === 1 || $r['vehicle_total'] === null) {
        return 'Price on Request';
    }
    $days = max(1, (int) $r['days']);
    if ($days === 1) {
        return '$' . vehicle_price($r['vehicle_total']) . ' per day';
    }
    $low = (int) $r['low_days'];
    $high = (int) $r['high_days'];
    if ($low && $high) {
        return $low . ' low season day' . ($low > 1 ? 's' : '') . ' + ' . $high . ' high season day' . ($high > 1 ? 's' : '')
            . ' = $' . vehicle_price($r['vehicle_total']);
    }
    return '$' . vehicle_price((float) $r['vehicle_total'] / $days) . ' per day';
}
