<?php
// Make sure pages from old site still redirect
if ($page == 'rentals') {
    switch ($_GET['page']) {
        case "reservations":
            header('Location: rental-form.php');
            break;
        case "faq":
            header('Location: faq.php');
            break;
        case "antigua":
            header('Location: antigua.php');
            break;
    }
}

$siteName = 'Titi Rent-a-Car Antigua';
$siteUrl = 'https://www.titirentacarantigua.com';
$organizationId = $siteUrl . '/#organization';
$websiteId = $siteUrl . '/#website';
$pageTitle = isset($pageTitle) && trim($pageTitle) !== '' ? trim($pageTitle) : (isset($title) && trim($title) !== '' ? trim($title) : $siteName);
$metaDescription = isset($description) ? trim($description) : '';
$ogImageUrl = $siteUrl . '/images/TITI-Office_Photo2.jpg';
$ogType = 'website';
$canonicalPath = '/';

if ($page === 'contact') {
    $canonicalPath = '/contact.php';
} elseif ($page === 'faq') {
    $canonicalPath = '/faq.php';
} elseif ($page === 'rentalform') {
    $canonicalPath = '/rental-form.php';
}

$canonicalUrl = $siteUrl . $canonicalPath;
$webPageId = $canonicalUrl . '#webpage';

$structuredData = isset($structuredData) && is_array($structuredData) ? $structuredData : array();

$structuredDataGraph = array(
    array(
        '@type' => 'LocalBusiness',
        '@id' => $organizationId,
        'name' => $siteName,
        'url' => $siteUrl . '/',
        'image' => $siteUrl . '/images/TITI-Office_Photo2.jpg',
        'logo' => $siteUrl . '/images/TITI-Logo-White.png',
        'telephone' => '+1-268-460-1452',
        'email' => 'mailto:titirentacarantigua@gmail.com',
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => 'Falmouth Harbour',
            'addressLocality' => 'St Paul\'s',
            'addressCountry' => 'AG',
        ),
        'openingHoursSpecification' => array(
            array(
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
                'opens' => '08:00',
                'closes' => '17:00',
            ),
            array(
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Sunday',
                'opens' => '08:00',
                'closes' => '13:00',
            ),
        ),
        'areaServed' => array(
            '@type' => 'Place',
            'name' => 'Antigua and Barbuda',
        ),
        'sameAs' => array(
            'https://www.titivacationhomes.com/',
        ),
    ),
    array(
        '@type' => 'WebSite',
        '@id' => $websiteId,
        'url' => $siteUrl . '/',
        'name' => $siteName,
        'publisher' => array(
            '@id' => $organizationId,
        ),
    ),
    array(
        '@type' => 'WebPage',
        '@id' => $webPageId,
        'url' => $canonicalUrl,
        'name' => $pageTitle,
        'description' => $metaDescription,
        'isPartOf' => array(
            '@id' => $websiteId,
        ),
        'about' => array(
            '@id' => $organizationId,
        ),
    ),
);

if (!empty($structuredData)) {
    $structuredDataGraph = array_merge($structuredDataGraph, $structuredData);
}

$jsonLd = array(
    '@context' => 'https://schema.org',
    '@graph' => $structuredDataGraph,
);
?>
<?php include_once 'connection.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?php echo htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" itemprop="image" content="<?php echo htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:secure_url" content="<?php echo htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($siteName . ' office and vehicle rental services in Antigua', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <script type="application/ld+json"><?php echo json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&family=Poppins:ital,wght@0,200;0,400;0,700;1,200;1,400;1,700&display=swap" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="style.css">
    <link type="text/css" rel="stylesheet" href="js/datetimepicker/jquery.datetimepicker.css">
    <link type="text/css" rel="stylesheet" href="js/validity/jquery.validity.css">
    <script src="js/jquery-1.8.2.min.js" type="text/javascript"></script>
</head>

<body id="<?php echo $page ?>-page">

    <div id="nav-overlay"></div>
    <header>
        <div class="section-inner-wrap">
            <a href="/" class="logo-link"><img class="logo" src="images/TITI-Logo-White.png" width="150" alt="Titi Rent-a-Car Antigua logo" /></a>
            <nav>
                <a class="<?php if ($page == 'rentals') echo 'current' ?>" href="/"><span>Rentals</span></a>
                <span class="mobile-hide">|</span>
                <a target="_blank" href="https://titivacationhomes.com"><span>Vacation Homes<span></a>
                <span class="mobile-hide">|</span>
                <a target="_blank" href="https://titivacationhomes.com/tito.php"><span>TITO 2 Charters<span></a>
                <span class="mobile-hide">|</span>
                <a class="<?php if ($page == 'contact') echo 'current' ?>" href="contact.php"><span>Contact<span></a>
                <span class="mobile-hide">|</span>
                <a class="<?php if ($page == 'faq') echo 'current' ?>" href="faq.php"><span>Info & FAQ</span></a>
            </nav>
            <a id="mobile-menu"><img src="images/menu.png" width="40" height="28" alt="Open site menu" /></a>
        </div>
    </header>
