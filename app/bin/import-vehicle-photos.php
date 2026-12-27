<?php

declare(strict_types=1);

/*
 * One-off: put the old site's vehicle photos into public/uploads/vehicles/, where this version keeps them, and
 * set each vehicle's photo (vehicles.image) to it:
 *
 *   images/vehicles/<slug>.jpg  →  public/uploads/vehicles/700/<slug>.jpg        (shown on the site, at most 700 px wide)
 *                               →  public/uploads/vehicles/original/<slug>.jpg   (kept as it was)
 *
 * The old site showed images/vehicles/<slug>.jpg for each vehicle (a placeholder when there was none), so a
 * vehicle gets the photo named after its slug. Photos uploaded later in the admin are saved as AVIF.
 *
 * Run it after `php core/bin/migrate.php`. Safe to run again: files already there are left alone and a vehicle
 * that already has a photo keeps it (use --force to replace both).
 *
 *   php app/bin/import-vehicle-photos.php [--dry-run] [--force]                     from this repository's history
 *   php app/bin/import-vehicle-photos.php /path/to/old/site [--dry-run] [--force]   from a folder on this server
 *
 * From history: the old site's last commit (OLD_SITE_COMMIT) still has images/vehicles/ (plain files, no LFS);
 * the server's checkout is a full clone, so git can read them. From a folder: give the one the live site is served
 * from (it contains images/vehicles/), e.g. ~/public_html/_domains/titirentacarantigua.com. Nothing at the source
 * is changed.
 */

if (PHP_SAPI !== 'cli') {   // command line only, never over the web
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Db;

const OLD_SITE_COMMIT = '437f9a0';   // fix/seasonal-pricing-and-emails: what the old live site ran
const PHOTO_WIDTH = 700;

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$force = in_array('--force', $args, true);
$paths = array_values(array_filter($args, static fn (string $a): bool => !str_starts_with($a, '--')));

if (count($paths) > 1) {
    fwrite(STDERR, "Usage: php app/bin/import-vehicle-photos.php [/path/to/old/site] [--dry-run] [--force]\n");
    exit(1);
}

$tmp = null;
if ($paths === []) {
    $tmp = photos_from_git();
    $from = $tmp;
} else {
    $from = rtrim($paths[0], '/') . '/images/vehicles';
    if (!is_dir($from)) {
        fwrite(STDERR, "No folder at $from\nGive the folder the live site is served from (the one containing images/vehicles/).\n");
        exit(1);
    }
}

$to = BASE_PATH . '/public/uploads/vehicles';
try {
    $vehicles = Db::all('SELECT id, vehicle, slug, image, showing FROM vehicles ORDER BY id');
} catch (Throwable $e) {
    fwrite(STDERR, 'Could not read the vehicles table (' . $e->getMessage() . "). Has `php core/bin/migrate.php` been run?\n");
    exit(1);
}

$copied = 0;
$set = 0;
$missing = 0;
foreach ($vehicles as $v) {
    $file = $v['slug'] . '.jpg';
    $source = "$from/$file";
    $label = sprintf('%-3s %-28s', $v['id'], $v['vehicle'] . ((int) $v['showing'] === 1 ? '' : ' (hidden)'));
    if ((string) $v['image'] !== '' && !$force) {
        echo "$label keeps its photo " . $v['image'] . (is_file("$to/" . PHOTO_WIDTH . '/' . $v['image']) ? '' : '  (FILE MISSING)') . "\n";
        continue;
    }
    if (!preg_match('/^[a-z0-9_-]+$/i', (string) $v['slug']) || !is_file($source) || @getimagesize($source) === false) {
        echo "$label no old photo ($file): upload one in the admin\n";
        $missing++;
        continue;
    }
    $shown = "$to/" . PHOTO_WIDTH . "/$file";
    $original = "$to/original/$file";
    if ($dryRun) {
        echo "$label would import $file\n";
        $copied++;
        continue;
    }
    foreach ([dirname($shown), dirname($original)] as $dir) {
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            fwrite(STDERR, "Could not create $dir\n");
            exit(1);
        }
    }
    if (!is_file($original) || $force) {
        copy($source, $original) && chmod($original, 0644);
    }
    if (!is_file($shown) || $force) {
        write_photo($source, $shown);
        $copied++;
    }
    Db::exec('UPDATE vehicles SET image = ? WHERE id = ?', [$file, (int) $v['id']]);
    $set++;
    echo "$label imported $file (" . round(filesize($source) / 1024) . ' KB → ' . round(filesize($shown) / 1024) . " KB)\n";
}

echo "\n" . ($dryRun ? 'Would import' : 'Imported') . " $copied, photos set $set, without a photo $missing.\n";
exit($missing > 0 ? 1 : 0);

/** Saves the photo at most PHOTO_WIDTH wide as a JPEG (a smaller one is copied as it is). */
function write_photo(string $source, string $target): void
{
    [$width, $height] = getimagesize($source) ?: [0, 0];
    if ($width <= PHOTO_WIDTH) {
        copy($source, $target) && chmod($target, 0644);
        return;
    }
    $image = imagecreatefromjpeg($source);
    $scaled = $image !== false ? imagescale($image, PHOTO_WIDTH, (int) round($height * PHOTO_WIDTH / $width), IMG_BICUBIC) : false;
    if ($scaled === false || !imagejpeg($scaled, $target, 84)) {
        fwrite(STDERR, "Could not resize $source\n");
        exit(1);
    }
    chmod($target, 0644);
}

/** Writes the old site's images/vehicles/*.jpg from OLD_SITE_COMMIT into a temporary folder; returns its path. */
function photos_from_git(): string
{
    $git = static function (array $args): string {
        $cmd = 'git -C ' . escapeshellarg(BASE_PATH) . ' ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>/dev/null';
        exec($cmd, $out, $status);
        if ($status !== 0) {
            fwrite(STDERR, "git could not read the old site's photos (commit " . OLD_SITE_COMMIT . "). Give the old site's folder instead.\n");
            exit(1);
        }
        return implode("\n", $out);
    };
    $names = array_filter(explode("\n", $git(['ls-tree', '--name-only', OLD_SITE_COMMIT . ':images/vehicles/'])),
        static fn (string $n): bool => (bool) preg_match('/^[A-Za-z0-9._-]+\.jpg$/', $n));
    $dir = sys_get_temp_dir() . '/titi-vehicle-photos-' . bin2hex(random_bytes(4));
    mkdir($dir, 0700);
    register_shutdown_function(static function () use ($dir): void {
        array_map('unlink', glob("$dir/*") ?: []);
        @rmdir($dir);
    });
    echo 'Reading ' . count($names) . ' photos from git (commit ' . OLD_SITE_COMMIT . ")...\n\n";
    foreach ($names as $name) {
        $cmd = 'git -C ' . escapeshellarg(BASE_PATH) . ' show ' . escapeshellarg(OLD_SITE_COMMIT . ':images/vehicles/' . $name) . ' > ' . escapeshellarg("$dir/$name");
        exec($cmd, $out, $status);
    }
    return $dir;
}
