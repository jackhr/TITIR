<?php

declare(strict_types=1);

use Core\Audit;
use Core\Db;
use Core\Request;
use Core\Response;

/*
 * Prices & seasons: the low-season periods (which 2+ day rate a day pays), the insurance classes with their
 * excess (shown with the insurance option), and the add-ons offered on the rental form (e.g. a child seat).
 * Each vehicle's own prices are on its page under Vehicles. The rules are in app/data/pricing.php.
 */

function admin_prices(Request $request): Response
{
    $categories = Db::all('SELECT c.code, c.excess, COUNT(v.id) AS vehicles FROM vehicle_categories c LEFT JOIN vehicles v ON v.category = c.code GROUP BY c.code, c.excess, c.position ORDER BY c.position, c.code');
    $unknown = Db::all('SELECT v.category AS code, COUNT(*) AS vehicles FROM vehicles v LEFT JOIN vehicle_categories c ON c.code = v.category WHERE c.code IS NULL GROUP BY v.category ORDER BY v.category');
    return admin_render('pricing/index', [
        'seasons' => low_seasons(),
        'categories' => $categories,
        'unknown' => $unknown,
        'addOns' => add_ons(false),
    ], 'Prices & seasons');
}

// ---- Low seasons -------------------------------------------------------------------------------------------

/** "06-01", "6-1", "06/01" → "06-01" (a real day of the year; 29 February is allowed), or null. */
function admin_month_day(string $value): ?string
{
    if (!preg_match('~^\s*(\d{1,2})\s*[-/.]\s*(\d{1,2})\s*$~', $value, $m) || !checkdate((int) $m[1], (int) $m[2], 2000)) {
        return null;
    }
    return sprintf('%02d-%02d', $m[1], $m[2]);
}

/** @return array{0: ?array{start_md: string, end_md: string, label: string}, 1: ?string} */
function admin_season_fields(Request $request): array
{
    $start = admin_month_day($request->input('start'));
    $end = admin_month_day($request->input('end'));
    $label = mb_substr($request->input('label'), 0, 60);
    if ($start === null || $end === null) {
        return [null, 'Please enter the first and last day as month-day, e.g. 06-01 for 1 June.'];
    }
    if ($end < $start) {
        return [null, 'The last day must be on or after the first day. For a season that runs over New Year, add two: one up to 12-31 and one from 01-01.'];
    }
    return [['start_md' => $start, 'end_md' => $end, 'label' => $label], null];
}

function admin_season_text(array $row): string
{
    return season_label(['start' => $row['start_md'], 'end' => $row['end_md']]) . ($row['label'] !== '' ? ' (' . $row['label'] . ')' : '');
}

function admin_season_create(Request $request): Response
{
    [$fields, $error] = admin_season_fields($request);
    if ($error !== null) {
        return admin_back('/admin/prices', $error, 'error');
    }
    Db::exec('INSERT INTO low_seasons (start_md, end_md, label) VALUES (?, ?, ?)', [$fields['start_md'], $fields['end_md'], $fields['label']]);
    Audit::log('season_added', 'season', Db::insertId(), ['name' => admin_season_text($fields)]);
    return admin_back('/admin/prices', 'Added the low season ' . admin_season_text($fields) . '.');
}

function admin_season_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = Db::one('SELECT start_md, end_md, label FROM low_seasons WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/prices', 'That season no longer exists.', 'error');
    }
    [$fields, $error] = admin_season_fields($request);
    if ($error !== null) {
        return admin_back('/admin/prices', $error, 'error');
    }
    Db::exec('UPDATE low_seasons SET start_md = ?, end_md = ?, label = ? WHERE id = ?', [$fields['start_md'], $fields['end_md'], $fields['label'], $id]);
    $changes = admin_changes($before, $fields, ['start_md' => 'First day', 'end_md' => 'Last day', 'label' => 'Name']);
    if ($changes !== []) {
        Audit::log('season_updated', 'season', $id, ['name' => admin_season_text($fields), 'changes' => $changes]);
    }
    return admin_back('/admin/prices', 'Saved the low season ' . admin_season_text($fields) . '.');
}

function admin_season_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $row = Db::one('SELECT start_md, end_md, label FROM low_seasons WHERE id = ?', [$id]);
    if ($row === null) {
        return admin_back('/admin/prices');
    }
    Db::exec('DELETE FROM low_seasons WHERE id = ?', [$id]);
    Audit::log('season_deleted', 'season', $id, ['name' => admin_season_text($row)]);
    return admin_back('/admin/prices', 'Deleted the low season ' . admin_season_text($row) . '. Those days now pay the high-season rate.');
}

// ---- Insurance classes (excess) ----------------------------------------------------------------------------

/** The excess from the form: a whole number of dollars, 0–1,000,000 (commas and $ allowed), or null. */
function admin_excess(string $value): ?int
{
    $value = str_replace([',', '$', ' '], '', $value);
    return preg_match('/^\d{1,7}$/', $value) && (int) $value <= 1000000 ? (int) $value : null;
}

function admin_category_create(Request $request): Response
{
    $code = strtoupper(trim($request->input('code')));
    $excess = admin_excess($request->input('excess'));
    if (!preg_match('/^[A-Z0-9-]{1,5}$/', $code)) {
        return admin_back('/admin/prices', 'A class code is 1–5 letters, digits or dashes, e.g. B-2.', 'error');
    }
    if ($excess === null) {
        return admin_back('/admin/prices', 'Please enter the excess as a whole number of dollars, e.g. 1800.', 'error');
    }
    if (Db::value('SELECT code FROM vehicle_categories WHERE code = ?', [$code]) !== null) {
        return admin_back('/admin/prices', 'There is already a class ' . $code . '.', 'error');
    }
    $position = (int) Db::value('SELECT COALESCE(MAX(position), 0) FROM vehicle_categories') + 1;
    Db::exec('INSERT INTO vehicle_categories (code, excess, position) VALUES (?, ?, ?)', [$code, $excess, $position]);
    Audit::log('category_added', 'category', null, ['name' => $code, 'changes' => ['Excess' => ['—', '$' . number_format($excess)]]]);
    return admin_back('/admin/prices', 'Added the class ' . $code . '.');
}

function admin_category_update(Request $request, array $params): Response
{
    $code = (string) $params['code'];
    $before = Db::one('SELECT excess FROM vehicle_categories WHERE code = ?', [$code]);
    $excess = admin_excess($request->input('excess'));
    if ($before === null) {
        return admin_back('/admin/prices', 'That class no longer exists.', 'error');
    }
    if ($excess === null) {
        return admin_back('/admin/prices', 'Please enter the excess as a whole number of dollars, e.g. 1800.', 'error');
    }
    Db::exec('UPDATE vehicle_categories SET excess = ? WHERE code = ?', [$excess, $code]);
    if ((int) $before['excess'] !== $excess) {
        Audit::log('category_updated', 'category', null, ['name' => $code, 'changes' => ['Excess' => ['$' . number_format((int) $before['excess']), '$' . number_format($excess)]]]);
    }
    return admin_back('/admin/prices', 'Saved the class ' . $code . '.');
}

function admin_category_delete(Request $request, array $params): Response
{
    $code = (string) $params['code'];
    $used = (int) Db::value('SELECT COUNT(*) FROM vehicles WHERE category = ?', [$code]);
    if ($used > 0) {
        return admin_back('/admin/prices', 'The class ' . $code . ' is used by ' . $used . ' vehicle' . ($used === 1 ? '' : 's') . '; move them to another class first.', 'error');
    }
    if (Db::exec('DELETE FROM vehicle_categories WHERE code = ?', [$code]) > 0) {
        Audit::log('category_deleted', 'category', null, ['name' => $code]);
    }
    return admin_back('/admin/prices', 'Deleted the class ' . $code . '.');
}

// ---- Add-ons -----------------------------------------------------------------------------------------------

/** @return array{0: ?array{name: string, price_per_day: float, showing: int}, 1: ?string} */
function admin_add_on_fields(Request $request): array
{
    $name = $request->input('name');
    $price = str_replace(['$', ' '], '', $request->input('price_per_day'));
    if ($name === '' || mb_strlen($name) > 60) {
        return [null, 'Please enter a name (up to 60 characters).'];
    }
    if (!is_numeric($price) || $price < 0 || $price > 100000) {
        return [null, 'Please enter the price per day in dollars, e.g. 5 or 7.50.'];
    }
    return [['name' => $name, 'price_per_day' => round((float) $price, 2), 'showing' => $request->input('showing') === '1' ? 1 : 0], null];
}

/** Add-ons in their order: [id => name]. @return array<int, string> */
function admin_add_on_lineup(): array
{
    return array_column(Db::all('SELECT id, name FROM add_ons ORDER BY position, id'), 'name', 'id');
}

function admin_add_on_create(Request $request): Response
{
    [$fields, $error] = admin_add_on_fields($request);
    if ($error !== null) {
        return admin_back('/admin/prices', $error, 'error');
    }
    $fields['showing'] = 1;
    $position = (int) Db::value('SELECT COALESCE(MAX(position), 0) FROM add_ons') + 1;
    Db::exec('INSERT INTO add_ons (name, price_per_day, showing, position) VALUES (?, ?, 1, ?)', [$fields['name'], $fields['price_per_day'], $position]);
    Audit::log('add_on_added', 'add_on', Db::insertId(), ['name' => $fields['name']]);
    return admin_back('/admin/prices', 'Added ' . $fields['name'] . '.');
}

function admin_add_on_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = Db::one('SELECT name, price_per_day, showing FROM add_ons WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/prices', 'That add-on no longer exists.', 'error');
    }
    [$fields, $error] = admin_add_on_fields($request);
    if ($error !== null) {
        return admin_back('/admin/prices', $error, 'error');
    }
    Db::exec('UPDATE add_ons SET name = ?, price_per_day = ?, showing = ? WHERE id = ?', [$fields['name'], $fields['price_per_day'], $fields['showing'], $id]);
    $after = Db::one('SELECT name, price_per_day, showing FROM add_ons WHERE id = ?', [$id]) ?? $before;
    $changes = admin_changes($before, $after, ['name' => 'Name', 'price_per_day' => 'Price per day', 'showing' => 'Offered'], ['showing']);
    if ($changes !== []) {
        Audit::log('add_on_updated', 'add_on', $id, ['name' => $fields['name'], 'changes' => $changes]);
    }
    return admin_back('/admin/prices', 'Saved ' . $fields['name'] . '.');
}

function admin_add_on_order(Request $request): Response
{
    $before = admin_add_on_lineup();
    admin_renumber('add_ons', 'position', admin_posted_order($request, array_map('intval', array_keys($before))));
    $after = admin_add_on_lineup();
    if ($after !== $before) {
        Audit::log('add_on_order_changed', 'add_on', null, ['changes' => ['Order' => [admin_names(array_values($before)), admin_names(array_values($after))]]]);
    }
    return admin_back('/admin/prices', 'Saved the add-on order.');
}

function admin_add_on_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $name = Db::value('SELECT name FROM add_ons WHERE id = ?', [$id]);
    if ($name === null) {
        return admin_back('/admin/prices');
    }
    Db::exec('DELETE FROM add_ons WHERE id = ?', [$id]);
    admin_renumber('add_ons', 'position', array_map('intval', array_keys(admin_add_on_lineup())));
    Audit::log('add_on_deleted', 'add_on', $id, ['name' => $name]);
    return admin_back('/admin/prices', 'Deleted ' . $name . '. Past requests keep it.');
}
