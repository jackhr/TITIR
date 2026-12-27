<?php
/**
 * @var list<array<string,mixed>> $rows @var array{key: string, dir: string, sql: string, columns: array} $sort
 * @var string $show all|new|confirmed|cancelled @var array<string,int|string> $counts requests per status
 * @var int $page @var int $pages @var int $total @var int $from @var int $to
 */
$badge = static fn (string $status): string => '<span class="badge ' . ['new' => 'new', 'confirmed' => 'ok', 'cancelled' => 'off'][$status] . '">' . e(REQUEST_STATUSES[$status] ?? $status) . '</span>';
$base = '/admin/requests' . ($show === 'all' ? '' : '?show=' . $show);
?>
<section class="card">
    <div class="card-head">
        <h1>Rental requests</h1>
        <nav class="tabs">
            <a href="/admin/requests" class="<?= $show === 'all' ? 'current' : '' ?>">All <span class="count"><?= e(array_sum(array_map('intval', $counts))) ?></span></a>
<?php foreach (REQUEST_STATUSES as $key => $label) { ?>
            <a href="/admin/requests?show=<?= e($key) ?>" class="<?= $show === $key ? 'current' : '' ?>"><?= e($label) ?> <span class="count"><?= e((int) ($counts[$key] ?? 0)) ?></span></a>
<?php } ?>
        </nav>
    </div>
    <p class="muted">Every request sent through the rental form, newest first (click a column heading to sort). Each one was also emailed to the office. Open one to see the customer's details, then mark it confirmed or cancelled.</p>
    <table>
        <thead><tr>
<?php foreach (['id' => '#', 'customer' => 'Customer', 'vehicle' => 'Vehicle', 'pickup' => 'Pick up', 'return' => 'Return', 'days' => 'Days', 'total' => 'Quoted', 'status' => 'Status'] as $key => $label) { ?>
            <?= admin_sort_th($label, $key, $sort, $base) ?>
<?php } ?>
        </tr></thead>
        <tbody>
<?php foreach ($rows as $row) { ?>
            <tr class="<?= $row['status'] === 'cancelled' ? 'is-off' : '' ?>">
                <td><a href="/admin/requests/<?= e($row['id']) ?>"><?= e($row['id']) ?></a></td>
                <td><a href="/admin/requests/<?= e($row['id']) ?>"><?= e($row['name']) ?></a><br><span class="muted">sent <?= e(date('j M Y, g:i a', strtotime((string) $row['created_at']))) ?></span></td>
                <td><?= e($row['vehicle_name']) ?><?= (int) $row['is_vip'] === 1 ? ' <span class="badge vip">VIP</span>' : '' ?></td>
                <td><?= e(date('D j M Y', strtotime((string) $row['pickup_date']))) ?><br><span class="muted"><?= e($row['pickup_location']) ?></span></td>
                <td><?= e(date('D j M Y', strtotime((string) $row['return_date']))) ?></td>
                <td><?= e($row['days']) ?></td>
                <td><?= $row['total'] === null ? '<span class="muted">On request</span>' : 'US$' . e(vehicle_price($row['total'])) ?></td>
                <td><?= $badge((string) $row['status']) ?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>
<?php if ($total === 0) { ?>
    <p class="muted">No <?= $show === 'all' ? '' : e(strtolower(REQUEST_STATUSES[$show])) . ' ' ?>requests<?= $show === 'all' ? ' yet' : '' ?>.</p>
<?php } else { ?>
    <?php $pageUrl = admin_sorted_page_url($base, $sort); include __DIR__ . '/../_pager.php'; ?>
<?php } ?>
</section>
