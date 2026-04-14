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
$pageTitle = isset($pageTitle) && trim($pageTitle) !== '' ? trim($pageTitle) : (isset($title) && trim($title) !== '' ? trim($title) : $siteName);
$metaDescription = isset($description) ? trim($description) : '';
$canonicalPath = '/';

if ($page === 'contact') {
    $canonicalPath = '/contact.php';
} elseif ($page === 'faq') {
    $canonicalPath = '/faq.php';
} elseif ($page === 'information') {
    $canonicalPath = '/general-information.php';
} elseif ($page === 'rentalform') {
    $canonicalPath = '/rental-form.php';
}

$canonicalUrl = $siteUrl . $canonicalPath;
?>
<?php include_once 'connection.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" itemprop="image" content="https://www.titirentacarantigua.com/images/TITI-Office_Photo2.jpg">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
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
            <a href="index.php" class="logo-link"><img class="logo" src="images/TITI-Logo-White.png" width="150" alt="Titi Rent-a-Car Antigua logo" /></a>
            <nav>
                <a class="<?php if ($page == 'rentals') echo 'current' ?>" href="index.php"><span>Rentals</span></a>
                <span class="mobile-hide">|</span>
                <a target="_blank" href="https://titivacationhomes.com"><span>Vacation Homes<span></a>
                <span class="mobile-hide">|</span>
                <a class="<?php if ($page == 'contact') echo 'current' ?>" href="contact.php"><span>Contact<span></a>
                <span class="mobile-hide">|</span>
                <a class="<?php if ($page == 'faq') echo 'current' ?>" href="faq.php"><span>Info & FAQ</span></a>
            </nav>
            <a id="mobile-menu"><img src="images/menu.png" width="40" height="28" alt="Open site menu" /></a>
        </div>
    </header>
