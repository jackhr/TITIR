<?php

declare(strict_types=1);

use Core\Audit;
use Core\Config;
use Core\Db;
use Core\Request;
use Core\Response;
use Core\UploadError;
use Core\Uploads;

/*
 * Vehicles (app/data/vehicles.php): every vehicle with its prices, insurance class, photo and whether it is shown
 * on the site. Rental vehicles are listed cheapest first by themselves; the VIP vehicles' order is set here by
 * dragging (vip_order).
 */

const VEHICLE_NUMBERS = [
    // field => [label, min, max, whole number?]
    'price_day' => ['1-day price (US$)', 0, 100000, false],
    'price_twoday_low' => ['2+ days, low season, per day (US$)', 0, 100000, false],
    'price_twoday_high' => ['2+ days, high season, per day (US$)', 0, 100000, false],
    'insurance' => ['Insurance per day (US$)', 0, 127, true],
    'people' => ['Seats', 1, 99, true],
];

/** Labels for the audit log's "what changed" (column => label). */
const VEHICLE_LABELS = [
    'vehicle' => 'Name', 'type' => 'Type', 'category' => 'Insurance class', 'price_day' => '1-day price',
    'price_twoday_low' => '2+ days, low season', 'price_twoday_high' => '2+ days, high season', 'insurance' => 'Insurance per day',
    'people' => 'Seats', '4wd' => '4WD', 'manual' => 'Manual', 'showing' => 'Shown on the site', 'vip_order' => 'VIP order',
];
const VEHICLE_FLAGS = ['4wd', 'manual', 'showing'];

function admin_vehicles(Request $request): Response
{
    $all = Db::all("SELECT * FROM vehicles ORDER BY showing DESC, category = 'VIP', CASE WHEN category = 'VIP' THEN COALESCE(vip_order, 999) ELSE 0 END, price_day, vehicle, id");
    $vip = array_values(array_filter($all, static fn (array $v): bool => vehicle_is_vip($v) && (int) $v['showing'] === 1));
    return admin_render('vehicles/index', ['all' => $all, 'vip' => $vip], 'Vehicles');
}

/** VIP vehicles in their order: [id => name]. @return array<int, string> */
function admin_vip_lineup(): array
{
    return array_column(Db::all("SELECT id, vehicle FROM vehicles WHERE category = 'VIP' AND showing = 1 ORDER BY COALESCE(vip_order, 999), vehicle, id"), 'vehicle', 'id');
}

/** New VIP order from dragging: order[] = vehicle ids, top first. */
function admin_vip_order(Request $request): Response
{
    $before = admin_vip_lineup();
    $order = admin_posted_order($request, array_map('intval', array_keys($before)));
    admin_renumber('vehicles', 'vip_order', $order);
    $after = admin_vip_lineup();
    if ($after !== $before) {
        Audit::log('vip_order_changed', 'vehicle', null, ['changes' => ['VIP order' => [admin_names(array_values($before)), admin_names(array_values($after))]]]);
    }
    return admin_back('/admin/vehicles', 'Saved the VIP order.');
}

function admin_vehicle_new(Request $request): Response
{
    $blank = ['id' => null, 'vehicle' => '', 'slug' => '', 'type' => 'sedan', 'category' => 'C-1', 'price_day' => '', 'price_twoday_low' => '',
        'price_twoday_high' => '', 'insurance' => 10, 'people' => 5, '4wd' => 0, 'manual' => 0, 'showing' => 1, 'image' => null, 'vip_order' => null];
    return admin_render('vehicles/edit', ['vehicle' => $blank, 'types' => admin_vehicle_types(), 'categories' => vehicle_categories()], 'New vehicle');
}

function admin_vehicle_edit(Request $request, array $params): Response
{
    $vehicle = vehicle_find((int) $params['id']);
    if ($vehicle === null) {
        return admin_back('/admin/vehicles', 'That vehicle no longer exists.', 'error');
    }
    $categories = vehicle_categories();
    if (!isset($categories[$vehicle['category']])) {
        $categories[(string) $vehicle['category']] = 1500;
    }
    return admin_render('vehicles/edit', ['vehicle' => $vehicle, 'types' => admin_vehicle_types((string) $vehicle['type']), 'categories' => $categories], $vehicle['vehicle']);
}

/** Type choices: the filter types, the other known types, and any type already in use. @return list<string> */
function admin_vehicle_types(string $current = ''): array
{
    $used = array_column(Db::all('SELECT DISTINCT type FROM vehicles ORDER BY type'), 'type');
    return array_values(array_unique(array_filter([...VEHICLE_TYPES, ...$used, $current], static fn (string $t): bool => $t !== '' && $t !== 'taxi')));
}

function admin_vehicle_create(Request $request): Response
{
    [$fields, $error] = admin_vehicle_fields($request);
    if ($error !== null) {
        return admin_back('/admin/vehicles/new', $error, 'error');
    }
    $fields['slug'] = admin_vehicle_slug($fields['vehicle']);
    $fields['price_week_high'] = 0;   // not used by the site (see 0001_baseline.sql)
    $fields['price_week_low'] = 0;
    if ($fields['category'] === 'VIP') {
        $fields['vip_order'] = (int) Db::value("SELECT COALESCE(MAX(vip_order), 0) FROM vehicles WHERE category = 'VIP'") + 1;
    }
    $columns = array_keys($fields);
    Db::exec('INSERT INTO vehicles (`' . implode('`, `', $columns) . '`) VALUES (' . implode(', ', array_fill(0, count($columns), '?')) . ')', array_values($fields));
    $id = Db::insertId();
    Audit::log('vehicle_added', 'vehicle', $id, ['name' => $fields['vehicle']]);
    $photoError = admin_vehicle_save_photo($request, $id);
    return $photoError === null
        ? admin_back('/admin/vehicles/' . $id, 'Added ' . $fields['vehicle'] . '.')
        : admin_back('/admin/vehicles/' . $id, 'Added ' . $fields['vehicle'] . ', but the photo was not saved: ' . $photoError, 'error');
}

function admin_vehicle_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = vehicle_find($id);
    if ($before === null) {
        return admin_back('/admin/vehicles', 'That vehicle no longer exists.', 'error');
    }
    [$fields, $error] = admin_vehicle_fields($request);
    if ($error !== null) {
        return admin_back('/admin/vehicles/' . $id, $error, 'error');
    }
    if ($fields['category'] === 'VIP' && $before['vip_order'] === null) {
        $fields['vip_order'] = (int) Db::value("SELECT COALESCE(MAX(vip_order), 0) FROM vehicles WHERE category = 'VIP'") + 1;
    }
    $set = implode(', ', array_map(static fn (string $c): string => "`$c` = ?", array_keys($fields)));
    Db::exec("UPDATE vehicles SET $set WHERE id = ?", [...array_values($fields), $id]);
    $after = vehicle_find($id) ?? $before;
    $changes = admin_changes($before, $after, VEHICLE_LABELS, VEHICLE_FLAGS);
    if ($changes !== []) {
        Audit::log('vehicle_updated', 'vehicle', $id, ['name' => $after['vehicle'], 'changes' => $changes]);
    }
    $photoError = admin_vehicle_save_photo($request, $id);
    return $photoError === null
        ? admin_back('/admin/vehicles/' . $id, 'Saved ' . $fields['vehicle'] . '.')
        : admin_back('/admin/vehicles/' . $id, 'The details were saved, but the photo was not: ' . $photoError, 'error');
}

function admin_vehicle_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $vehicle = vehicle_find($id);
    if ($vehicle === null) {
        return admin_back('/admin/vehicles');
    }
    Db::exec('DELETE FROM vehicles WHERE id = ?', [$id]);
    admin_renumber('vehicles', 'vip_order', array_map('intval', array_keys(admin_vip_lineup())));
    $image = (string) ($vehicle['image'] ?? '');
    if ($image !== '' && Db::value('SELECT COUNT(*) FROM vehicles WHERE image = ?', [$image]) == 0) {
        Uploads::deleteImage(BASE_PATH . '/public/uploads/vehicles', $image, (array) Config::get('vehicle_photos.widths', [700]));
    }
    Audit::log('vehicle_deleted', 'vehicle', $id, ['name' => $vehicle['vehicle']]);
    return admin_back('/admin/vehicles', 'Deleted ' . $vehicle['vehicle'] . '. Its past requests keep its name.');
}

/**
 * Reads and checks the vehicle form. Returns [columns => values, null] or [null, message].
 * @return array{0: ?array<string, mixed>, 1: ?string}
 */
function admin_vehicle_fields(Request $request): array
{
    $name = $request->input('vehicle');
    $type = strtolower($request->input('type'));
    $category = $request->input('category');
    if ($name === '' || mb_strlen($name) > 30) {
        return [null, 'Please enter a name (up to 30 characters).'];
    }
    if (!in_array($type, admin_vehicle_types($type), true) || !preg_match('/^[a-z0-9-]{1,20}$/', $type)) {
        return [null, 'Please choose a type.'];
    }
    if ($category === '' || mb_strlen($category) > 5) {
        return [null, 'Please choose an insurance class.'];
    }
    $fields = ['vehicle' => $name, 'type' => $type, 'category' => $category];
    foreach (VEHICLE_NUMBERS as $field => [$label, $min, $max, $whole]) {
        $value = $request->input($field);
        if ($value === '' && $category === 'VIP' && $field !== 'people') {
            $value = '0';   // VIP vehicles have no price
        }
        if (!is_numeric($value) || $value < $min || $value > $max || ($whole && (string) (int) $value !== ltrim($value, '+'))) {
            return [null, $label . ' must be a ' . ($whole ? 'whole ' : '') . 'number from ' . $min . ' to ' . $max . '.'];
        }
        $fields[$field] = $whole ? (int) $value : round((float) $value, 2);
    }
    if ($category !== 'VIP' && ($fields['price_day'] <= 0 || $fields['price_twoday_low'] <= 0 || $fields['price_twoday_high'] <= 0)) {
        return [null, 'A rental vehicle needs all three prices (only VIP vehicles are "Price on Request").'];
    }
    foreach (VEHICLE_FLAGS as $flag) {
        $fields[$flag] = $request->input($flag) === '1' ? 1 : 0;
    }
    return [$fields, null];
}

/** Saves an uploaded photo (if one was chosen) as the vehicle's image. Returns null or an error message. */
function admin_vehicle_save_photo(Request $request, int $id): ?string
{
    $files = Uploads::files($request->files, 'photo');
    if ($files === []) {
        return null;
    }
    $settings = (array) Config::get('vehicle_photos');
    $dir = BASE_PATH . '/public/uploads/vehicles';
    try {
        $name = Uploads::saveImage($files[0], $dir, $settings['widths'], (int) $settings['max_bytes'], null, (string) ($settings['format'] ?? 'jpeg'));
    } catch (UploadError $e) {
        return $e->getMessage();
    }
    $old = (string) Db::value('SELECT image FROM vehicles WHERE id = ?', [$id]);
    Db::exec('UPDATE vehicles SET image = ? WHERE id = ?', [$name, $id]);
    if ($old !== '' && Db::value('SELECT COUNT(*) FROM vehicles WHERE image = ?', [$old]) == 0) {
        Uploads::deleteImage($dir, $old, $settings['widths']);
    }
    Audit::log('vehicle_photo_changed', 'vehicle', $id, ['changes' => ['Photo' => [$old ?: '—', $name]]]);
    return null;
}

/** A unique slug for a new vehicle ("Toyota Yaris" → toyota_yaris): its address on the rental form (?v=). */
function admin_vehicle_slug(string $name): string
{
    $base = trim((string) preg_replace('/[^a-z0-9]+/', '_', strtolower($name)), '_') ?: 'vehicle';
    $slug = $base;
    for ($i = 2; Db::value('SELECT id FROM vehicles WHERE slug = ?', [$slug]) !== null; $i++) {
        $slug = $base . '_' . $i;
    }
    return $slug;
}
