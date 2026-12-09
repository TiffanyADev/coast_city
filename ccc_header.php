<!-- Coast City Computers Header component -->
<?php
	// Which page is being viewed? (e.g. "ccc_about.php")
	$current_page = basename($_SERVER["PHP_SELF"]);

	// Nav menu: file name => link text. Add a page here and it appears on every page.
	$nav_links = [
		"ccc_home.php"    => "Home",
		"ccc_about.php"   => "About Us",
		"ccc_contact.php" => "Contact Us"
	];
?>
<header class="site-header">
	<!-- Holiday lights: a PHP loop prints one <li> per bulb; CSS colors and lights them -->
	<ul class="lights" aria-hidden="true">
		<?php for ($i = 0; $i < 30; $i++): ?>
			<li></li>
		<?php endfor; ?>
	</ul>

	<div class="header-top container">
		<a class="brand" href="ccc_home.php">Coast City Computers</a>
		<p class="header-phone">Buy Online or Call: <a href="tel:18005551212">1-800-555-1212</a></p>
	</div>

	<nav class="site-nav" aria-label="Main">
		<ul class="container">
			<?php foreach ($nav_links as $file => $label): ?>
				<li>
					<a href="<?php echo $file; ?>"<?php if ($file === $current_page) echo ' aria-current="page"'; ?>><?php echo $label; ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</header>
