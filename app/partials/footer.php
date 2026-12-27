<?php
/* Page footer. $page is set by the page (see header.php). */
$footerNav = [
    ['/', 'rentals', 'Rentals'],
    ['/faq', 'faq', 'Info & FAQ'],
    ['https://www.titivacationhomes.com/', '', 'Vacation Homes'],
    ['/contact', 'contact', 'Contact'],
];
?>
	<footer>
		<div class="section-inner-wrap">
			<a href="/" class="logo-link"><img class="logo" src="<?= e(asset('img/titi-logo-white.png')) ?>" width="150" height="39" alt="Titi Rent-a-Car Antigua logo"></a>
			<p>Falmouth Harbour<br>St Paul's, Antigua</p>
			<p>Mon-Sat: 08:00 - 17:00 &nbsp; &bull; &nbsp; Sun: 08:00 - 13:00</p>
			<p class="tel"><a href="tel:+12684601452">+1 (268) 460-1452</a> &nbsp; &bull; &nbsp; VHF #68 &nbsp; &bull; &nbsp; <a href="mailto:titirentacarantigua@gmail.com">titirentacarantigua@gmail.com</a></p>
			<nav>
<?php foreach ($footerNav as $i => [$href, $key, $label]) { ?>
				<?= $i > 0 ? '| ' : '' ?><a class="<?= $key !== '' && ($page ?? '') === $key ? 'current' : '' ?>" href="<?= e($href) ?>"><span><?= e($label) ?></span></a>
<?php } ?>
			</nav>
			<p class="smallprint copyright">&copy; <?= e(date('Y')) ?> Titi Rent-a-Car</p>
		</div>
	</footer>

</body>
</html>
