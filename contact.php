<?php $page = 'contact'; ?>
<?php $pageTitle = 'Contact | Titi Rent-a-Car Antigua'; ?>
<?php $description = 'Contact Titi Rent-a-Car Antigua easily via our online form, email, phone at +1 (268) 460-1452, or VHF radio #68. We\'re here to assist with your rental needs.'; ?>
<?php $structuredData = array(
    array(
        '@type' => 'ContactPage',
        '@id' => 'https://www.titirentacarantigua.com/contact.php#contactpage',
        'url' => 'https://www.titirentacarantigua.com/contact.php',
        'name' => $pageTitle,
        'description' => $description,
        'mainEntity' => array(
            '@id' => 'https://www.titirentacarantigua.com/#organization',
        ),
    ),
); ?>
<?php include_once 'includes/header.php'; ?>

<section class="masthead background-img">
    <div class="background"></div>
    <div class="overlay"></div>
    <div class="section-inner-wrap">
        <hgroup>
            <h1>Contact Titi Rent-a-Car</h1>
        </hgroup>
    </div>
</section>

<section class="features background-solid">
    <div class="section-inner-wrap">
        <hgroup>
            <h2>Contact Us</h2>
            <h3>Fill in the form below and we'll get back to you ASAP.</h3>
        </hgroup>
        <?php include("includes/contact-form.php"); ?>
        <!-- <h4>Titi Rent-a-Car<br>Falmouth Harbour<br>St. Paul's<br>Antigua</h4>
            <h3>Email: <a href="mailto:titirentacarantigua@gmail.com,titirentals268@gmail.com,jrainey@tropicalstudios.com">titirentacarantigua@gmail.com</a></h3>
            <h3>Phone: +1 (268) 460-1452</h3>
            <h3>VHF Channel: #68</h3>
            <br /> -->

    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
