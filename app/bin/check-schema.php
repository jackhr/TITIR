<?php

declare(strict_types=1);

/*
 * Compares this database with database/migrations/0001_baseline.sql before the baseline is recorded as applied.
 * Read-only: it changes nothing.
 *
 *   php app/bin/check-schema.php
 *
 * Every table and column in the baseline must exist (the site reads them); a missing one is a PROBLEM and the
 * exit code is 1: do not mark the baseline applied until it is sorted out. Extra tables or columns that the
 * baseline does not list are only reported: the site ignores them.
 */

if (PHP_SAPI !== 'cli') {   // command line only, never over the web
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Db;

$sql = (string) file_get_contents(BASE_PATH . '/database/migrations/0001_baseline.sql');
preg_match_all('/CREATE TABLE `([^`]+)` \((.*?)\n\)/s', $sql, $blocks, PREG_SET_ORDER);
$expected = [];
foreach ($blocks as [, $table, $body]) {
    preg_match_all('/^\s*`([^`]+)`/m', $body, $cols);
    $expected[$table] = $cols[1];
}
if ($expected === []) {
    fwrite(STDERR, "Could not read any tables from 0001_baseline.sql\n");
    exit(1);
}

try {
    $rows = Db::all('SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME, ORDINAL_POSITION');
} catch (Throwable $e) {
    fwrite(STDERR, 'Could not read the database (' . $e->getMessage() . "). Check the DB_* values in .env.\n");
    exit(1);
}
$live = [];
foreach ($rows as $row) {
    $live[$row['TABLE_NAME']][] = $row['COLUMN_NAME'];
}

$problems = 0;
foreach ($expected as $table => $columns) {
    if (!isset($live[$table])) {
        echo "PROBLEM  table $table is missing\n";
        $problems++;
        continue;
    }
    $missing = array_diff($columns, $live[$table]);
    $extra = array_diff($live[$table], $columns);
    foreach ($missing as $column) {
        echo "PROBLEM  $table.$column is missing\n";
        $problems++;
    }
    echo str_pad('ok', 9) . $table . ' (' . count($live[$table]) . ' columns'
        . ($extra === [] ? '' : '; also has ' . implode(', ', $extra) . ' (not in the baseline)') . ")\n";
}
$others = array_diff(array_keys($live), array_keys($expected));
if ($others !== []) {
    echo "\nOther tables (not part of the baseline; left alone): " . implode(', ', $others) . "\n";
}

echo $problems === 0
    ? "\nThe database matches the baseline. Next: php core/bin/migrate.php --mark-applied=site/0001_baseline.sql\n"
    : "\n$problems problem(s). Do not mark the baseline applied; send this output to whoever maintains the site.\n";
exit($problems === 0 ? 0 : 1);
