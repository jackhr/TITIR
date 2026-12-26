<?php

declare(strict_types=1);

use Core\Audit;
use Core\Db;
use Core\Request;
use Core\Response;

/*
 * Rental requests sent from the rental form (rental_requests, app/data/rental_requests.php): list, details, and the
 * status (New → Confirmed or Cancelled). Customers' details are personal data: shown here only, never written to
 * the audit log.
 */

function admin_requests(Request $request): Response
{
    $show = $request->query('show');
    $show = isset(REQUEST_STATUSES[$show]) ? $show : 'all';
    $where = $show === 'all' ? '' : 'WHERE status = ?';
    $whereParams = $show === 'all' ? [] : [$show];
    $perPage = 50;
    $total = (int) Db::value("SELECT COUNT(*) FROM rental_requests $where", $whereParams);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, (int) $request->query('page')), $pages);
    $sort = admin_sort($request, [
        'id' => [['id'], 'desc'],
        'customer' => [['name'], 'asc'],
        'vehicle' => [['vehicle_name'], 'asc'],
        'pickup' => [['pickup_date'], 'desc'],
        'return' => [['return_date'], 'desc'],
        'days' => [['days'], 'desc'],
        'total' => [['total'], 'desc'],
        'status' => [["FIELD(status, 'new', 'confirmed', 'cancelled')"], 'asc'],   // New first
    ], 'id', 'id DESC');
    $rows = Db::all(
        "SELECT id, created_at, status, vehicle_name, is_vip, pickup_date, return_date, days, pickup_location, name, total
           FROM rental_requests $where ORDER BY {$sort['sql']} LIMIT ? OFFSET ?",
        [...$whereParams, $perPage, ($page - 1) * $perPage]
    );
    $counts = array_column(Db::all('SELECT status, COUNT(*) AS n FROM rental_requests GROUP BY status'), 'n', 'status');
    return admin_render('requests/index', [
        'rows' => $rows,
        'sort' => $sort,
        'show' => $show,
        'counts' => $counts,
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'from' => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
        'to' => min($total, $page * $perPage),
    ], 'Requests');
}

/** @param array<string, string> $params */
function admin_request(Request $request, array $params): Response
{
    $row = rental_request_find((int) $params['id']);
    if ($row === null) {
        return admin_back('/admin/requests', 'That request no longer exists.', 'error');
    }
    $vehicle = $row['vehicle_id'] !== null ? vehicle_find((int) $row['vehicle_id']) : null;
    return admin_render('requests/show', ['r' => $row, 'vehicle' => $vehicle], 'Request #' . $row['id']);
}

/** Set a request's status (new, confirmed, cancelled). @param array<string, string> $params */
function admin_request_status(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $status = $request->input('status');
    if (!isset(REQUEST_STATUSES[$status])) {
        return admin_back('/admin/requests/' . $id, 'Please choose a status.', 'error');
    }
    $before = Db::value('SELECT status FROM rental_requests WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/requests', 'That request no longer exists.', 'error');
    }
    if ($before !== $status) {
        // PHP's clock, as created_at: MySQL's NOW() can be on another time zone.
        Db::exec('UPDATE rental_requests SET status = ?, status_changed_at = ? WHERE id = ?', [$status, date('Y-m-d H:i:s'), $id]);
        Audit::log('request_status_changed', 'rental_request', $id, ['changes' => ['Status' => [REQUEST_STATUSES[$before] ?? $before, REQUEST_STATUSES[$status]]]]);
    }
    return admin_back('/admin/requests/' . $id, 'Marked as ' . strtolower(REQUEST_STATUSES[$status]) . '.');
}

/** How many requests are still New (shown next to Requests in the menu). */
function admin_new_request_count(): int
{
    return (int) Db::value("SELECT COUNT(*) FROM rental_requests WHERE status = 'new'");
}
