<?php

declare(strict_types=1);

use Core\Db;

/*
 * Rental prices, the old site's rules (they were in js/page-rentalform.js and only ever worked out in the browser;
 * the server now works them out itself and never takes a price from the browser):
 *   - 1 day: the vehicle's 1-day price (price_day).
 *   - 2+ days: each day is charged the 2+ day rate of its season, price_twoday_low on a low-season day,
 *     price_twoday_high on any other day. The low seasons are in the low_seasons table (admin → Seasons).
 *   - Insurance (optional): the vehicle's daily insurance price (vehicles.insurance) for each day.
 *   - Add-ons (admin → Add-ons, e.g. a child seat): their daily price for each day.
 *   - VIP vehicles have no price: "Price on Request", no insurance.
 * The rental form's script repeats these rules to show the quote as the customer goes; the server's numbers are
 * the ones stored and emailed.
 */

/** The low-season periods: list of ['start' => 'MM-DD', 'end' => 'MM-DD', 'label' => …]. */
function low_seasons(): array
{
    return array_map(
        static fn (array $r): array => ['id' => (int) $r['id'], 'start' => (string) $r['start_md'], 'end' => (string) $r['end_md'], 'label' => (string) $r['label']],
        Db::all('SELECT id, start_md, end_md, label FROM low_seasons ORDER BY start_md, end_md, id')
    );
}

/** Whether a day falls in one of the low seasons (each repeats every year). */
function is_low_season(DateTimeInterface $day, array $seasons): bool
{
    $md = $day->format('m-d');
    foreach ($seasons as $season) {
        if ($season['start'] <= $md && $md <= $season['end']) {
            return true;
        }
    }
    return false;
}

/** "1 June – 14 July" for a season. */
function season_label(array $season): string
{
    $f = static fn (string $md): string => (DateTimeImmutable::createFromFormat('!Y-m-d', '2001-' . $md) ?: new DateTimeImmutable())->format('j F');
    return $f($season['start']) . ' – ' . $f($season['end']);
}

/** Add-ons offered on the form, in order. */
function add_ons(bool $showingOnly = true): array
{
    return Db::all('SELECT * FROM add_ons' . ($showingOnly ? ' WHERE showing = 1' : '') . ' ORDER BY position, id');
}

/**
 * The quote for a rental: vehicle row, pick-up and return dates (return after pick-up), insurance yes/no and the
 * chosen add-on rows. VIP: only the day count (all money values null).
 * @return array{days: int, low_days: int, high_days: int, vip: bool, insurance_per_day: float, add_ons_per_day: float,
 *               vehicle_total: ?float, add_ons_total: ?float, total: ?float, day_rate: ?float, low_rate: ?float, high_rate: ?float}
 */
function rental_quote(array $vehicle, DateTimeImmutable $pickup, DateTimeImmutable $return, bool $insurance, array $addOns, ?array $seasons = null): array
{
    $days = max(1, (int) $pickup->diff($return)->days);
    $vip = vehicle_is_vip($vehicle);
    $quote = ['days' => $days, 'low_days' => 0, 'high_days' => 0, 'vip' => $vip, 'insurance_per_day' => 0.0, 'add_ons_per_day' => 0.0,
        'vehicle_total' => null, 'add_ons_total' => null, 'total' => null, 'day_rate' => null, 'low_rate' => null, 'high_rate' => null];
    if ($vip) {
        return $quote;
    }
    $seasons ??= low_seasons();
    if ($days > 1) {
        for ($i = 0; $i < $days; $i++) {
            is_low_season($pickup->modify("+$i day"), $seasons) ? $quote['low_days']++ : $quote['high_days']++;
        }
        $quote['low_rate'] = (float) $vehicle['price_twoday_low'];
        $quote['high_rate'] = (float) $vehicle['price_twoday_high'];
        $vehicleTotal = $quote['low_days'] * $quote['low_rate'] + $quote['high_days'] * $quote['high_rate'];
    } else {
        $quote['day_rate'] = (float) $vehicle['price_day'];
        is_low_season($pickup, $seasons) ? $quote['low_days'] = 1 : $quote['high_days'] = 1;
        $vehicleTotal = $quote['day_rate'];
    }
    $quote['insurance_per_day'] = $insurance ? (float) $vehicle['insurance'] : 0.0;
    $quote['add_ons_per_day'] = array_sum(array_map(static fn (array $a): float => (float) $a['price_per_day'], $addOns));
    $quote['vehicle_total'] = round($vehicleTotal, 2);
    $quote['add_ons_total'] = round(($quote['insurance_per_day'] + $quote['add_ons_per_day']) * $days, 2);
    $quote['total'] = round($quote['vehicle_total'] + $quote['add_ons_total'], 2);
    return $quote;
}

/** "$45 per day", or "$40 per day (3 low season) + $45 per day (2 high season)" for a quote. */
function quote_rate_text(array $quote): string
{
    if ($quote['vip']) {
        return 'Price on Request';
    }
    if ($quote['day_rate'] !== null) {
        return '$' . vehicle_price($quote['day_rate']) . ' per day';
    }
    if ($quote['low_days'] && $quote['high_days']) {
        return '$' . vehicle_price($quote['low_rate']) . ' per day (' . $quote['low_days'] . ' low season) + $'
            . vehicle_price($quote['high_rate']) . ' per day (' . $quote['high_days'] . ' high season)';
    }
    return '$' . vehicle_price($quote['low_days'] ? $quote['low_rate'] : $quote['high_rate']) . ' per day';
}
