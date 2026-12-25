<?php

declare(strict_types=1);

use Core\Db;

/*
 * Vehicles: the list on the home page and step 1 of the rental form. A vehicle is listed when `showing` is 1.
 * Rental vehicles come first, cheapest first (then by name); VIP vehicles (category "VIP") follow in their own
 * order (vip_order) and have no price ("Price on Request"). Managed in the admin under Vehicles.
 */

/** Filter buttons above the list: type => [button label, select label]. "vip" filters on the VIP category. */
const VEHICLE_FILTERS = [
    'hatchback' => ['Hatchback', 'Hatchbacks'],
    'sedan' => ['Sedan', 'Sedans'],
    'suv' => ['SUV', 'SUVs'],
    'truck' => ['Truck', 'Trucks'],
    'van' => ['Van', 'Vans'],
];

/** Vehicle types the admin offers (the filters above, plus the types the VIP vehicles use). */
const VEHICLE_TYPES = ['hatchback', 'sedan', 'suv', 'truck', 'van', 'sport', 'bus'];

/** Every listed vehicle, in the site's order: rental vehicles by price then name, then VIP by vip_order. */
function listed_vehicles(): array
{
    return Db::all(
        "SELECT * FROM vehicles WHERE showing = 1 AND type != 'taxi'
         ORDER BY category = 'VIP', CASE WHEN category = 'VIP' THEN COALESCE(vip_order, 999) ELSE 0 END, price_day, vehicle, id"
    );
}

function vehicle_is_vip(array $vehicle): bool
{
    return strtoupper((string) ($vehicle['category'] ?? '')) === 'VIP';
}

/** URL of a vehicle's photo (public/uploads/vehicles/700/<image>), or the logo when it has none. */
function vehicle_image_url(array $vehicle): string
{
    $image = (string) ($vehicle['image'] ?? '');
    return $image === '' ? asset('img/titi-logo.png') : upload('vehicles/700/' . $image);
}

function vehicle_find(int $id): ?array
{
    return Db::one('SELECT * FROM vehicles WHERE id = ?', [$id]);
}

/** A listed vehicle by its slug (the rental form's ?v=), or null. */
function vehicle_by_slug(string $slug): ?array
{
    if ($slug === '' || strlen($slug) > 99) {
        return null;
    }
    return Db::one("SELECT * FROM vehicles WHERE slug = ? AND showing = 1 AND type != 'taxi' ORDER BY id LIMIT 1", [$slug]);
}

/** A price as the site shows it: 45 → "45", 45.5 → "45.50". */
function vehicle_price(mixed $price): string
{
    $price = round((float) $price, 2);
    return $price == floor($price) ? (string) (int) $price : number_format($price, 2, '.', '');
}

/** The insurance classes with their excess, in order: code => excess. */
function vehicle_categories(): array
{
    $out = [];
    foreach (Db::all('SELECT code, excess FROM vehicle_categories ORDER BY position, code') as $row) {
        $out[(string) $row['code']] = (int) $row['excess'];
    }
    return $out;
}

/** The excess shown with a vehicle's insurance option: its class's, or $1,500 (as the old site) for an unknown class. */
function vehicle_excess(array $vehicle, ?array $categories = null): int
{
    $categories ??= vehicle_categories();
    return $categories[(string) $vehicle['category']] ?? 1500;
}

/** The vehicle a photo of the old site belonged to (images/vehicles/<slug>.jpg), for the old addresses. */
function vehicle_by_old_image(string $file): ?array
{
    if (!preg_match('~^([a-z0-9_-]+)\.jpg$~i', $file, $m)) {
        return null;
    }
    return Db::one('SELECT * FROM vehicles WHERE slug = ? AND image IS NOT NULL ORDER BY id LIMIT 1', [$m[1]]);
}
