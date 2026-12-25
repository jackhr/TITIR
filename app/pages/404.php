<?php
/** Not found (any address the site does not have). */
$page = 'not-found';
$title = 'Page not found | Titi Rent-a-Car Antigua';
$description = 'This page does not exist.';
include __DIR__ . '/../partials/header.php';
?>

<section class="masthead background-img">
    <div class="background"></div>
    <div class="overlay"></div>
    <div class="section-inner-wrap">
        <hgroup>
            <h1>Page not found</h1>
        </hgroup>
    </div>
</section>

<section class="features background-solid">
    <div class="section-inner-wrap">
        <p class="center">Sorry, that page does not exist. <a href="/">See our vehicles</a> or <a href="/rental-form">send a rental request</a>.</p>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
