<?php
/*
 * Page header: <head> (title, description, canonical link, Open Graph and schema.org data as the old site had),
 * logo and the menu. Each page sets before including this file:
 *   $page            short name, also the <body> id (<page>-page) that site.css uses: rentals, rentalform, faq,
 *                    contact, not-found
 *   $path            the page's address, e.g. '/faq' (canonical link and schema.org page id)
 *   $title           the <title>
 *   $description     meta description
 *   $structuredData  extra schema.org nodes for this page (optional)
 *   $scripts         scripts from outside hosts (optional; e.g. captcha_script()), loaded deferred
 *
 * Search engines may list the site on production only: every page outside production (staging, local) and the
 * 404 page say noindex.
 */
$noindex = ($page ?? '') === 'not-found' || !Core\Config::isProduction();
$scripts = $scripts ?? [];
$siteName = 'Titi Rent-a-Car Antigua';
$home = url('/');
$canonical = url($path ?? '/');
$ogImage = url(asset('img/titi-office-2.jpg'));
$organizationId = $home . '#organization';
$websiteId = $home . '#website';
$graph = [
    [
        '@type' => 'LocalBusiness',
        '@id' => $organizationId,
        'name' => $siteName,
        'url' => $home,
        'image' => $ogImage,
        'logo' => url(asset('img/titi-logo-white.png')),
        'telephone' => '+1-268-460-1452',
        'email' => 'mailto:titirentacarantigua@gmail.com',
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Falmouth Harbour', 'addressLocality' => 'St Paul\'s', 'addressCountry' => 'AG'],
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '08:00', 'closes' => '17:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Sunday', 'opens' => '08:00', 'closes' => '13:00'],
        ],
        'areaServed' => ['@type' => 'Place', 'name' => 'Antigua and Barbuda'],
        'sameAs' => ['https://www.titivacationhomes.com/'],
    ],
    ['@type' => 'WebSite', '@id' => $websiteId, 'url' => $home, 'name' => $siteName, 'publisher' => ['@id' => $organizationId]],
    [
        '@type' => 'WebPage',
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $title,
        'description' => $description,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $organizationId],
    ],
];
$graph = array_merge($graph, $structuredData ?? []);
$nav = [
    ['/', 'rentals', 'Rentals', false],
    ['https://titivacationhomes.com', '', 'Vacation Homes', true],
    ['https://titivacationhomes.com/tito.php', '', 'TITO 2 Charters', true],
    ['/contact', 'contact', 'Contact', false],
    ['/faq', 'faq', 'Info & FAQ', false],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="<?= $noindex ? 'noindex, nofollow' : 'index, follow' ?>">
    <meta name="description" content="<?= e($description) ?>">
    <title><?= e($title) ?></title>
<?php if (!$noindex) { ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
<?php } ?>
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:alt" content="<?= e($siteName) ?> office and vehicle rental services in Antigua">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <link rel="icon" href="/favicon.ico">
    <link rel="preload" href="<?= e(asset('fonts/poppins-400.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($scripts as $script) { ?>
    <script src="<?= e($script) ?>" async defer></script>
<?php } ?>
</head>
<body id="<?= e($page) ?>-page">

    <div id="nav-overlay"></div>
    <header>
        <div class="section-inner-wrap">
            <a href="/" class="logo-link"><img class="logo" src="<?= e(asset('img/titi-logo-white.png')) ?>" width="150" height="39" alt="Titi Rent-a-Car Antigua logo"></a>
            <nav id="site-nav">
<?php foreach ($nav as $i => [$href, $key, $label, $external]) { ?>
<?php if ($i > 0) { ?>
                <span class="mobile-hide">|</span>
<?php } ?>
                <a class="<?= $key !== '' && $page === $key ? 'current' : '' ?>" href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>><span><?= e($label) ?></span></a>
<?php } ?>
            </nav>
            <button type="button" id="mobile-menu" aria-controls="site-nav" aria-expanded="false"><img src="<?= e(asset('img/menu.png')) ?>" width="40" height="28" alt="Open site menu"></button>
        </div>
    </header>
